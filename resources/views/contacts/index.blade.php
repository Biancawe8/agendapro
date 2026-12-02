<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Minha Agenda') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('contacts.pdf') }}"
                   class="inline-flex items-center px-6 py-3 bg-red-600 border border-transparent rounded-full font-bold text-white uppercase tracking-widest hover:bg-red-700 transition-all duration-300 shadow-lg">
                    📄 PDF
                </a>

                <a href="{{ route('contacts.create') }}"
                   class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg transition-all duration-300 transform hover:scale-110 active:scale-95 shadow-lg flex items-center">
                    + Novo Contato
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Barra de Busca Moderna -->
            <div class="mb-8">
                <form action="{{ route('contacts.index') }}" method="GET" class="relative group">
                    <div class="flex items-center">
                        <input type="text" name="search" value="{{ $search ?? '' }}"
                               placeholder="Buscar por nome ou e-mail..."
                               class="w-full pl-12 pr-4 py-4 rounded-2xl border-none shadow-sm focus:ring-2 focus:ring-indigo-500 transition-all duration-300 bg-white"
                        >
                        <!-- Ícone de Lupa -->
                        <div class="absolute left-4 text-gray-400 group-focus-within:text-indigo-500 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>

                        <!-- Botão de Limpar (só aparece se houver busca) -->
                        @if($search)
                            <a href="{{ route('contacts.index') }}" class="absolute right-24 text-gray-400 hover:text-red-500 transition-colors">
                                Limpar
                            </a>
                        @endif

                        <button type="submit" class="absolute right-3 bg-indigo-600 text-white px-6 py-2 rounded-xl font-bold hover:bg-indigo-700 transition-all transform active:scale-95 shadow-md">
                            Buscar
                        </button>
                    </div>
                </form>
            </div>

            <!-- Grid de Contatos - Responsivo -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($contacts as $contact)
                    <div class="bg-white overflow-hidden shadow-md rounded-xl border border-gray-100 hover:shadow-2xl transition-shadow duration-300 group">
                        <div class="p-6">
                            <div class="flex items-center mb-4">
                                <div class="w-14 h-14 rounded-2xl shadow-lg overflow-hidden transform group-hover:rotate-12 transition-transform">
                                    @if($contact->photo)
                                        <img src="{{ asset('storage/' . $contact->photo) }}" alt="{{ $contact->name }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-2xl uppercase">
                                            {{ substr($contact->name, 0, 1) }}
                                        </div>
                                    @endif
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-lg font-bold text-gray-800">{{ $contact->name }}</h3>
                                    <span class="text-xs font-semibold px-2 py-1 bg-gray-100 text-gray-600 rounded-md uppercase tracking-wider">
                                        {{ $contact->type }}
                                    </span>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <p class="text-gray-600 flex items-center">
                                    <span class="mr-2">📞</span> {{ $contact->phone }}
                                </p>
                                @if($contact->email)
                                <p class="text-gray-600 flex items-center">
                                    <span class="mr-2">✉️</span> {{ $contact->email }}
                                </p>
                                @endif
                            </div>

                            <div class="mt-6 flex justify-end space-x-3 border-t pt-4">
                                        <!-- Botão Editar -->
                             <a href="{{ route('contacts.edit', $contact) }}" class="text-blue-500 hover:text-blue-700 transition-transform hover:scale-125">
                                  ✏️
                             </a>

                            <!-- Botão Excluir -->
                           <form action="{{ route('contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este contato?');">
                             @csrf
                             @method('DELETE')
                               <button type="submit" class="text-red-500 hover:text-red-700 transition-transform hover:scale-125">
                               🗑️
                              </button>
                               </form>
                             </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-3xl p-12 text-center shadow-sm">
                        <div class="text-6xl mb-4">🔍</div>
                        <h3 class="text-xl font-bold text-gray-700">Nenhum contato encontrado</h3>
                        <p class="text-gray-500 mt-2">Não encontramos resultados para "{{ $search }}".</p>
                        <a href="{{ route('contacts.index') }}" class="mt-4 inline-block text-indigo-600 font-bold hover:underline">
                            Ver todos os contatos
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>