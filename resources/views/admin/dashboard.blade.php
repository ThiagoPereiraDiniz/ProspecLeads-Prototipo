<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Painel do Admin
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Bem-vindo, {{ auth()->user()->name }}!</h3>

                <p>Este é o painel do Admin. Aqui você poderá:</p>
                <ul class="list-disc ml-6 mt-2">
                    <li>Visualizar todos os leads</li>
                    <li>Gerenciar usuários (Promoters)</li>
                    <li>Editar ou remover leads</li>
                </ul>

                <a href="{{ route('admin.leads') }}" class="mt-4 inline-block px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                    Ver Leads
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
