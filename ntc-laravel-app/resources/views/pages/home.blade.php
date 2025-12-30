{{-- Home migrado 1:1 desde index.html (sin rediseño; solo adaptación a Blade) --}}
@extends('layouts.app')

@section('body-class', 'home-eight')

@section('content')
    @include('pages.partials.index-content')
@endsection

@push('scripts')
    <script src="{{ asset('js/custom-swiper2.js') }}"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        // Evita errores cuando el markup del contador no está presente.
        const elementoDias = document.getElementById('days');
        const elementoHoras = document.getElementById('hours');
        const elementoMinutos = document.getElementById('minutes');
        const elementoSegundos = document.getElementById('seconds');
        const elementoTimer = document.querySelector('.timer');

        if (!elementoDias || !elementoHoras || !elementoMinutos || !elementoSegundos) {
          // Esta vista no contiene el contador; no ejecutar.
          // (Mantiene consola limpia y evita fallos por null).
          return;
        }

        // Revisar si ya existe una fecha de inicio en localStorage
        let fechaInicioIso = localStorage.getItem('fechaInicio');

        if (!fechaInicioIso) {
          const ahora = new Date();
          fechaInicioIso = ahora.toISOString();
          localStorage.setItem('fechaInicio', fechaInicioIso);
        }

        // Calcular fecha límite (120 días después de la fecha de inicio)
        const fechaLimite = new Date(fechaInicioIso);
        fechaLimite.setDate(fechaLimite.getDate() + 120);

        const funcionCuentaRegresiva = setInterval(function () {
          const ahoraMs = new Date().getTime();
          const distancia = fechaLimite.getTime() - ahoraMs;

          const dias = Math.floor(distancia / (1000 * 60 * 60 * 24));
          const horas = Math.floor((distancia % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
          const minutos = Math.floor((distancia % (1000 * 60 * 60)) / (1000 * 60));
          const segundos = Math.floor((distancia % (1000 * 60)) / 1000);

          elementoDias.innerText = dias;
          elementoHoras.innerText = horas;
          elementoMinutos.innerText = minutos;
          elementoSegundos.innerText = segundos;

          if (distancia < 0) {
            clearInterval(funcionCuentaRegresiva);
            if (elementoTimer) {
              elementoTimer.innerHTML = 'EXPIRED';
            }
          }
        }, 1000);
      });
    </script>
@endpush
