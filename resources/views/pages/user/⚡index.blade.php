<?php

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

new class extends Component {
    use WithPagination;

    public function render()
    {
        return $this->view([
            'users' => User::paginate(10),
        ])
            ->layout('layouts::app')
            ->title('User Index');
    }

    public function delete($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();

            session()->flash('message', 'Data User Berhasil Dihapus.');
        } catch (\Throwable $th) {
            session()->flash('error', 'Gagal menghapus data user. Silakan coba lagi.');
        }
    }
};
?>

<div>
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Tabel User</h1>

        <a class="border-2 border-black bg-white px-5 py-3 font-semibold text-black shadow-[4px_4px_0_0] hover:translate-1 hover:shadow-none focus:ring-2 focus:ring-yellow-300 focus:outline-0 hover:transition-all"
            href="/create-user" wire:navigate>
            Tambah User
        </a>
    </div>

    @if (session()->has('message'))
        <div role="alert" class="border-2 bg-green-100 p-4 text-green-900 shadow-[4px_4px_0_0] mt-10 mb-5">
            <div class="flex items-start gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor" class="mt-0.5 size-4">
                    <path fill-rule="evenodd"
                        d="M8 15A7 7 0 1 0 8 1a7 7 0 0 0 0 14Zm3.844-8.791a.75.75 0 0 0-1.188-.918l-3.7 4.79-1.649-1.833a.75.75 0 1 0-1.114 1.004l2.25 2.5a.75.75 0 0 0 1.15-.043l4.25-5.5Z"
                        clip-rule="evenodd"></path>
                </svg>

                <strong class="block flex-1 leading-tight font-semibold">
                    {{ session('message') }}
                </strong>
            </div>
        </div>
    @endif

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

    <div class="overflow-x-auto rounded border border-gray-300 shadow-sm mt-5">
        <table class="min-w-full divide-y-2 divide-gray-200">
            <thead class="ltr:text-left rtl:text-right">
                <tr class="*:font-medium *:text-gray-900">
                    <th class="px-3 py-2 whitespace-nowrap">Name</th>
                    <th class="px-3 py-2 whitespace-nowrap">Email</th>
                    <th class="px-3 py-2 whitespace-nowrap">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @forelse ($users as $user)
                    <tr>
                        <td class="px-3 py-2 whitespace-nowrap">{{ $user->name }}</td>
                        <td class="px-3 py-2 whitespace-nowrap">{{ $user->email }}</td>
                        <td class="flex items-center gap-2 px-3 py-2 whitespace-nowrap">
                            <a href="/edit-user/{{ $user->id }}" wire:navigate
                                class="border-2 cursor-pointer border-black bg-white px-2 py-1 font-semibold text-black shadow-[4px_4px_0_0] hover:translate-1 hover:shadow-none focus:outline-0 hover:transition-all">
                                Edit
                            </a>
                            <button onclick="confirm('Yakin ingin menghapus user ini?')"
                                wire:click="delete({{ $user->id }})"
                                class="border-2 cursor-pointer border-red-600 bg-red-100 px-2 py-1 font-semibold text-red-600 shadow-[4px_4px_0_0] hover:translate-1 hover:shadow-none focus:outline-0 hover:transition-all">
                                Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="px-3 py-2 text-center">Tidak ada data user.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">
        {{ $users->links() }}
    </div>
</div>
