
<div class="conteudo">

    {{-- Mensagem de sucesso --}}
    @if ($successMessage)
        <div class="banner-sucesso" role="status" aria-live="polite">

            <i class="bi bi-check-circle-fill"></i>

            <div class="flex-grow-1">
                <strong>Cadastro realizado com sucesso!</strong>
                <div>{{ $successMessage }}</div>
            </div>

            <button
                type="button"
                class="btn-close"
                aria-label="Fechar"
                wire:click="$set('successMessage', '')">
            </button>

        </div>
    @endif

    {{-- Título --}}
    <div class="titulo-secao">

        <small>Gerenciamento</small>

        <h2>Cadastrar usuário</h2>

        <p>
            Preencha os dados abaixo para adicionar um novo usuário ao sistema.
        </p>

    </div>

    {{-- Formulário --}}
    <div class="formulario-card">

        <div class="card-titulo">

            <i class="bi bi-person-plus-fill"></i>

            <div>
                <h5>Informações do usuário</h5>
                <p>Informe os dados para realizar o cadastro.</p>
            </div>

        </div>

        <form wire:submit="save">

            {{-- Nome --}}
            <div class="mb-4">

                <label for="name" class="form-label">
                    Nome completo
                </label>

                <div class="input-group-custom">

                    <i class="bi bi-person"></i>

                    <input
                        type="text"
                        id="name"
                        class="form-control @error('name') is-invalid @enderror"
                        wire:model.live.debounce.500ms="name"
                        placeholder="Digite o nome completo"
                    >

                </div>

                @error('name')
                    <div class="text-danger small mt-2">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        {{ $message }}
                    </div>
                @enderror

            </div>

            {{-- E-mail --}}
            <div class="mb-4">

                <label for="email" class="form-label">
                    Endereço de e-mail
                </label>

                <div class="input-group-custom">

                    <i class="bi bi-envelope"></i>

                    <input
                        type="email"
                        id="email"
                        class="form-control @error('email') is-invalid @enderror"
                        wire:model.live.debounce.500ms="email"
                        placeholder="exemplo@email.com"
                    >

                </div>

                @error('email')
                    <div class="text-danger small mt-2">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        {{ $message }}
                    </div>
                @enderror

            </div>

            {{-- Senha --}}
            <div class="mb-4">

                <label for="password" class="form-label">
                    Senha
                </label>

                <div class="input-group-custom">

                    <i class="bi bi-lock"></i>

                    <input
                        type="password"
                        id="password"
                        class="form-control @error('password') is-invalid @enderror"
                        wire:model.live.debounce.500ms="password"
                        placeholder="Mínimo de 8 caracteres"
                    >

                </div>

                @error('password')
                    <div class="text-danger small mt-2">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        {{ $message }}
                    </div>
                @enderror

            </div>

            {{-- Confirmar senha --}}
            <div class="mb-4">

                <label for="password_confirmation" class="form-label">
                    Confirmar senha
                </label>

                <div class="input-group-custom">

                    <i class="bi bi-lock-fill"></i>

                    <input
                        type="password"
                        id="password_confirmation"
                        class="form-control @error('password') is-invalid @enderror"
                        wire:model.live.debounce.500ms="password_confirmation"
                        placeholder="Digite novamente sua senha"
                    >

                </div>

                @error('password')
                    <div class="text-danger small mt-2">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        {{ $message }}
                    </div>
                @enderror

            </div>

            {{-- Botão cadastrar --}}
            <div class="d-flex justify-content-end mt-5">

                <button
                    type="submit"
                    class="btn btn-cadastrar"
                    wire:loading.attr="disabled"
                    wire:target="save"
                >

                    <span wire:loading.remove wire:target="save">
                        <i class="bi bi-check-circle me-2"></i>
                        Cadastrar usuário
                    </span>

                    <span wire:loading wire:target="save">
                        <span class="spinner-border spinner-border-sm me-2"></span>
                        Salvando...
                    </span>

                </button>

            </div>

        </form>

    </div>

    {{-- Rodapé --}}
    <div class="rodape">

        <i class="bi bi-shield-lock me-1"></i>
        Sistema de Gerenciamento de Usuários

    </div>

</div>
