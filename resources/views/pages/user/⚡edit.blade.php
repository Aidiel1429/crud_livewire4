<?php

use App\Models\User;
use Livewire\Component;
use Livewire\Attributes\Validate;

new class extends Component {
    public User $user;

    #[Validate('required|string|max:255')]
    public $name;

    #[Validate('required|email|max:255')]
    public $email;

    public function mount($id)
    {
        $this->user = User::findOrFail($id);
        $this->name = $this->user->name;
        $this->email = $this->user->email;
    }

    public function update()
    {
        $this->validate();

        try {
            $this->user->update([
                'name' => $this->name,
                'email' => $this->email,
            ]);

            session()->flash('message', 'Data User Berhasil Diperbarui.');

            return redirect()->route('user.index');
        } catch (\Throwable $th) {
            session()->flash('error', 'Gagal memperbarui data user. Silakan coba lagi.');
        }
    }

    public function render()
    {
        return $this->view()->layout('layouts::app')->title('Edit User');
    }
};
?>

<div class="px-100">
    <h1 class="text-2xl font-bold">Edit User</h1>

    @if (session()->has('error'))
        <div role="alert" class="border-2 bg-red-100 p-4 text-red-900 shadow-[4px_4px_0_0] mt-10 mb-5">
            <div class="flex items-start gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="mt-0.5 size-4">
                    <path fill-rule="evenodd"
                        d="M6.701 2.25c.577-1 2.02-1 2.598 0l5.196 9a1.5 1.5 0 0 1-1.299 2.25H2.804a1.5 1.5 0 0 1-1.3-2.25l5.197-9ZM8 4a.75.75 0 0 1 .75.75v3a.75.75 0 1 1-1.5 0v-3A.75.75 0 0 1 8 4Zm0 8a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"
                        clip-rule="evenodd"></path>
                </svg>

                <strong class="block flex-1 leading-tight font-semibold">
                    {{ session('error') }}
                </strong>
            </div>
        </div>
    @endif

    <form class="mt-5" wire:submit="update">
        <label for="name">
            <span class="text-sm font-semibold"> Name </span>

            <input type="text" id="name" wire:model="name"
                class="mt-0.5 mb-5 w-full h-10 py-5 px-3 border-2 border-black shadow-[4px_4px_0_0] outline-none sm:text-sm">
            {{ $errors->first('name') }}
        </label>

        <label for="email">
            <span class="text-sm font-semibold"> Email </span>

            <input type="email" id="email" wire:model="email"
                class="mt-0.5 w-full h-10 py-5 px-3 border-2 border-black shadow-[4px_4px_0_0] outline-none sm:text-sm">
            {{ $errors->first('email') }}
        </label>
        <div class="flex justify-end">
            <button type="submit"
                class="mt-10 border-2 cursor-pointer border-black bg-white px-5 py-3 font-semibold text-black shadow-[4px_4px_0_0] hover:translate-1 hover:shadow-none focus:outline-0 hover:transition-all">
                <p wire:loading.remove>Edit User</p>
                <p wire:loading>Loading...</p>
            </button>
        </div>
    </form>
</div>
