import fs from 'node:fs/promises';
import path from 'node:path';

/**
 * Auditoría simple de assets en /public.
 * - Recolecta rutas referenciadas desde Blade/HTML/CSS/JS (sin ejecutar código).
 * - Compara con el listado real de archivos en /public.
 * - Genera reportes JSON en /reports.
 *
 * Nota: esto es heurístico; el borrado debe hacerse solo con evidencia sólida.
 */

const raizRepo = path.resolve(process.cwd());
const rutaPublic = path.join(raizRepo, 'public');
const rutaReports = path.join(raizRepo, 'reports');

const carpetasCodigo = [
  path.join(raizRepo, 'resources', 'views'),
  path.join(raizRepo, 'resources', 'js'),
  path.join(raizRepo, 'resources', 'css'),
  path.join(raizRepo, 'public', 'js'),
  path.join(raizRepo, 'public', 'css'),
  path.join(raizRepo, 'public', 'fonts'),
  path.join(raizRepo, 'public', 'webfonts'),
];

const extensionesAnalizables = new Set([
  '.blade.php', '.php', '.html',
  '.js', '.mjs', '.cjs',
  '.css', '.scss',
]);

const ignorarPublic = new Set([
  '.htaccess',
  'index.php',
  'favicon.ico',
  'robots.txt',
  // build/* suele ser generado por Vite
]);

function esUrlExterna(valor) {
  return /^https?:\/\//i.test(valor) || /^\/\//.test(valor) || /^data:/i.test(valor) || /^mailto:/i.test(valor) || /^tel:/i.test(valor);
}

function esRutaDentroDe(directorioPadre, rutaAbsoluta) {
  const rel = path.relative(directorioPadre, rutaAbsoluta);
  return rel && !rel.startsWith('..') && !path.isAbsolute(rel);
}

function normalizarReferencia(ref) {
  if (!ref) return null;

  const sinQuery = ref.split('?')[0].split('#')[0].trim();
  if (!sinQuery || esUrlExterna(sinQuery)) return null;

  // asset paths típicos: /css/app.css o css/app.css
  const sinSlashInicial = sinQuery.replace(/^\//, '');

  // Si apunta a rutas relativas tipo ../images/x.png no intentamos resolver a /public
  if (sinSlashInicial.startsWith('../') || sinSlashInicial.startsWith('./')) {
    return null;
  }

  // Evitar cosas como "#" o "javascript:"
  if (sinSlashInicial.startsWith('javascript:')) return null;

  return sinSlashInicial;
}

function normalizarParteRuta(ref) {
  if (!ref) return null;
  const sinQuery = ref.split('?')[0].split('#')[0].trim();
  if (!sinQuery) return null;
  return sinQuery;
}

function resolverReferenciaRelativaEnPublic(refCruda, archivoAbs) {
  const parte = normalizarParteRuta(refCruda);
  if (!parte || esUrlExterna(parte)) return null;

  // Si es absoluta desde raíz del sitio, se normaliza tal cual.
  if (parte.startsWith('/')) return normalizarReferencia(parte);

  // Intentar resolver rutas relativas (./, ../ o solo nombre) solo si el archivo fuente está dentro de /public
  if (!esRutaDentroDe(rutaPublic, archivoAbs)) return normalizarReferencia(parte);

  const directorioArchivo = path.dirname(archivoAbs);
  const candidatoAbs = path.resolve(directorioArchivo, parte);
  if (!esRutaDentroDe(rutaPublic, candidatoAbs)) return null;

  return aRutaPublicRelativa(candidatoAbs);
}

function extraerReferenciasDesdeContenido(contenido, archivoAbs) {
  const refs = new Set();

  // Blade/Laravel helpers: asset('...'), url('...')
  const regexHelpers = /\b(?:asset|url)\(\s*['"]([^'"]+)['"]\s*\)/g;
  for (const match of contenido.matchAll(regexHelpers)) {
    const ref = normalizarReferencia(match[1]);
    if (ref) refs.add(ref);
  }

  // HTML: src="..." / href="..."
  const regexHtmlAttrs = /\b(?:src|href)\s*=\s*['"]([^'"]+)['"]/g;
  for (const match of contenido.matchAll(regexHtmlAttrs)) {
    const ref = resolverReferenciaRelativaEnPublic(match[1], archivoAbs) ?? normalizarReferencia(match[1]);
    if (ref) refs.add(ref);
  }

  // CSS: url(...)
  const regexCssUrl = /url\(\s*(['"]?)([^'"\)]+)\1\s*\)/g;
  for (const match of contenido.matchAll(regexCssUrl)) {
    const ref = resolverReferenciaRelativaEnPublic(match[2], archivoAbs) ?? normalizarReferencia(match[2]);
    if (ref) refs.add(ref);
  }

  // JS/HTML: strings que parezcan rutas a assets en public
  const regexRutasComunes = /['"](css\/[^'"]+|js\/[^'"]+|images\/[^'"]+|img\/[^'"]+|fonts\/[^'"]+|webfonts\/[^'"]+|build\/[^'"]+|dashboard\/[^'"]+)['"]/g;
  for (const match of contenido.matchAll(regexRutasComunes)) {
    const ref = normalizarReferencia(match[1]);
    if (ref) refs.add(ref);
  }

  return refs;
}

async function listarArchivosRecursivo(dir) {
  const resultados = [];
  const entries = await fs.readdir(dir, { withFileTypes: true });
  for (const entry of entries) {
    const fullPath = path.join(dir, entry.name);
    if (entry.isDirectory()) {
      // Ignorar vendor/node_modules si se agrega en el futuro
      resultados.push(...await listarArchivosRecursivo(fullPath));
    } else {
      resultados.push(fullPath);
    }
  }
  return resultados;
}

async function leerTextoSeguro(filePath) {
  try {
    return await fs.readFile(filePath, 'utf8');
  } catch {
    return null;
  }
}

function aRutaRelativa(filePath) {
  return path.relative(raizRepo, filePath).replace(/\\/g, '/');
}

function aRutaPublicRelativa(filePath) {
  const rel = path.relative(rutaPublic, filePath).replace(/\\/g, '/');
  return rel;
}

async function main() {
  await fs.mkdir(rutaReports, { recursive: true });

  const mapaReferencias = new Map(); // ref -> {count, archivos:Set}

  for (const carpeta of carpetasCodigo) {
    try {
      const archivos = await listarArchivosRecursivo(carpeta);
      for (const archivo of archivos) {
        const ext = path.extname(archivo).toLowerCase();
        if (!extensionesAnalizables.has(ext)) continue;

        const contenido = await leerTextoSeguro(archivo);
        if (!contenido) continue;

        const refs = extraerReferenciasDesdeContenido(contenido, archivo);
        if (refs.size === 0) continue;

        for (const ref of refs) {
          const actual = mapaReferencias.get(ref) ?? { count: 0, archivos: new Set() };
          actual.count += 1;
          actual.archivos.add(aRutaRelativa(archivo));
          mapaReferencias.set(ref, actual);
        }
      }
    } catch {
      // carpeta no existe en este repo
    }
  }

  const usados = {};
  for (const [ref, info] of mapaReferencias.entries()) {
    usados[ref] = {
      ocurrencias: info.count,
      archivos: Array.from(info.archivos).sort(),
    };
  }

  const archivosPublic = await listarArchivosRecursivo(rutaPublic);
  const publicRel = archivosPublic
    .map(aRutaPublicRelativa)
    .filter((p) => !p.startsWith('../'))
    .filter((p) => p && !ignorarPublic.has(p));

  const usadosNormalizados = new Set(Object.keys(usados));

  // Considerar también referencias a directorios (p.ej. build/assets/...) donde no se lista cada archivo.
  // Aquí solo marcamos como usados los archivos exactos; la revisión final debe contemplar carpetas.

  const noReferenciados = publicRel.filter((p) => !usadosNormalizados.has(p));

  await fs.writeFile(path.join(rutaReports, 'assets-usados.json'), JSON.stringify(usados, null, 2));
  await fs.writeFile(path.join(rutaReports, 'assets-no-referenciados.json'), JSON.stringify(noReferenciados.sort(), null, 2));

  const resumen = {
    totalPublic: publicRel.length,
    totalReferenciasUnicas: usadosNormalizados.size,
    totalNoReferenciados: noReferenciados.length,
  };
  await fs.writeFile(path.join(rutaReports, 'assets-resumen.json'), JSON.stringify(resumen, null, 2));

  console.log('Auditoría completada.');
  console.log(resumen);
  console.log('Reportes:');
  console.log('- reports/assets-usados.json');
  console.log('- reports/assets-no-referenciados.json');
  console.log('- reports/assets-resumen.json');
}

await main();
