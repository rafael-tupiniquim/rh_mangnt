<div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-12 col-md-10 col-lg-6 col-xl-5">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">

                            <h4 class="mb-1">Alterar senha</h4>
                            <p class="text-muted small mb-4">Use uma senha com pelo menos 8 caracteres.</p>

                            <form action="{{ route('user.profile.update-password') }}" method="post">
                                @csrf

                                <div class="mb-4">
                                    <label for="current_password" class="form-label">Senha atual</label>
                                    <input type="password" name="current_password" id="current_password"
                                        class="form-control" autocomplete="current-password">
                                    @error('current_password')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="new_password" class="form-label">Nova senha</label>
                                    <input type="password" name="new_password" id="new_password" class="form-control"
                                        autocomplete="new-password">
                                    @error('new_password')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="new_password_confirmation" class="form-label">Confirmar nova
                                        senha</label>
                                    <input type="password" name="new_password_confirmation"
                                        id="new_password_confirmation" class="form-control" autocomplete="new-password">
                                    @error('new_password_confirmation')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary px-4">Alterar senha</button>
                                </div>
                            </form>

                            @if (session('error'))
                                <div class="alert alert-danger mt-3 mb-0">{{ session('error') }}</div>
                            @endif

                            @if (session('success'))
                                <div class="alert alert-success mt-3 mb-0">{{ session('success') }}</div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>