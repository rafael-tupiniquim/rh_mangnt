<x-layout-guest page-title="Recuperar senha">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-5">

            <!-- logo -->
            <div class="text-center mb-5">
                <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" width="200px">
            </div>

            <!-- forgot password -->
            <div class="card p-5">

            @if (!session('status'))
                    
                <p>Para recuperar a sua senha, por favor indique o seu email. Irá receber um email com um link para recuperar a senha.</p>

                <form action="{{ route('password.email') }}" method="post">

                    @csrf

                    <div class="mb-3">
                        <label for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email">
                        @error('email')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('login') }}">Já sei a minha senha?</a>
                        <button type="submit" class="btn btn-primary px-4">Enviar email</button>
                    </div>

                </form>

            @else   
            
                <div class="text-center mb-5"">
                    <p>Foi enviado um email para <strong>{{ session('status') }}</strong> com um link para recuperar a sua senha.</p>
                    <p class="mb-5">para voltar ao login, clique <a href="{{ route('login') }}">aqui</a>.</p>
                </div>
            @endif

            </div>

        </div>
    </div>
</div>

</x-layout-guest>