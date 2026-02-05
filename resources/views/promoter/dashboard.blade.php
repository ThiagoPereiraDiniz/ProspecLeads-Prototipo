<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Painel do Promoter
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Bem-vindo, {{ auth()->user()->name }}!</h3>

                <p>Este é o painel do Promoter. Aqui você poderá:</p>
                <ul class="list-disc ml-6 mt-2">
                    <li>Cadastrar novos leads</li>
                    <li>Visualizar leads existentes</li>
                    <li>Gerenciar suas informações de perfil</li>
                </ul>

                <form action="{{ route('leads.store') }}" method="POST" class="mt-6">
                    @csrf
                    <div class="mb-4">
                        <label for="name" class="block font-medium text-gray-700">Nome do Lead</label>
                        <input type="text" name="name" id="name" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <div class="mb-4">
                        <label for="email" class="block font-medium text-gray-700">Email</label>
                        <input type="email" name="email" id="email" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                    </div>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Cadastrar Lead</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
