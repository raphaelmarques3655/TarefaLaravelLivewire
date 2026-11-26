<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

#[Layout('layouts.app')]
class CadastroUsuario extends Component
{
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';

    public $successMessage = '';

    protected function rules()
    {
        return [
            'name' => 'required|min:3|max:100',

            'email' => [
                'required',
                'email',
                'regex:/\.com$/i',
                'unique:users,email',
            ],

            'password' => 'required|min:8|confirmed',

        ];
    }

    protected function messages()
    {
        return [
            'name.required' => 'O nome é obrigatório.',
            'name.min' => 'O nome deve ter pelo menos 3 caracteres.',
            'name.max' => 'O nome não pode ultrapassar 100 caracteres.',

            'email.required' => 'O e-mail é obrigatório.',
            'email.email' => 'Digite um endereço de e-mail válido.',
            'email.regex' => 'O e-mail deve terminar com .com.',
            'email.unique' => 'Este e-mail já está cadastrado.',

            'password.required' => 'A senha é obrigatória.',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres.',
            'password.confirmed' => 'As senhas não coincidem.',
        ];
    }

    // Validação instantânea
    public function updated($property)
    {
        if ($property === 'password_confirmation') {
            $this->validateOnly('password');
        } else {
            $this->validateOnly($property);
        }
    }

    public function save()
    {
        $this->successMessage = '';

        $validated = $this->validate();

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset([
            'name',
            'email',
            'password',
            'password_confirmation'
        ]);

        $this->resetValidation();

        $this->successMessage = 'Usuário cadastrado com sucesso!';
    }

    public function render()
    {
        return view('livewire.cadastro-usuario');
    }
}
