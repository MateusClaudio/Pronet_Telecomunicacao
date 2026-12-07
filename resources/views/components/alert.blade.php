@if( session()->has('success') )
    <div class="alert alert-success m-3" id="alertSuccess" role="alert">
        {{ session('success') }}
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        Swal.fire({
            title: "Pronto",
            text: "{{ session('success') }}",
            icon: "success"
            });
        })
    </script>
@endif

@if( session()->has('error') )
    <div class="alert alert-danger m-3" id="alertError" role="alert">
        {{ session('error') }}
    </div>
@endif

{{-- Alerta de erro de validação --}}
@if($errors->any())
    <div class="alert alert-danger m-3" id="alertDanger" role="alert">
        @foreach($errors->all() as $error)
            {{$error}} <br>
        @endforeach
    </div>
@endif