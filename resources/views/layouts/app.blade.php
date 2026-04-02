<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Evenza - Gestão de Eventos')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Yesteryear&display=swap" rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primario: '#1a1a1a',
                        primario_escuro: '#000000',
                        secundario: '#333333',
                        acento: '#ad8741',
                        claro: '#f8f9fa',
                        escuro: '#212529',
                        cinza: '#6c757d'
                    },
                    fontFamily: {
                        'titulo': ['Yesteryear', 'cursive'],
                    }
                }
            }
        }
    </script>
    <style>
        /* Melhorias de contraste e estilo para tabelas */
        table {
            border-collapse: collapse;
            border: 1px solid #d1d5db;
        }

        table thead {
            background-color: #f9fafb;
            border-bottom: 2px solid #d1d5db;
        }

        table thead th {
            color: #111827;
            font-weight: 600;
            padding: 6px 12px;
            text-align: left;
        }

        table tbody tr {
            border-bottom: 1px solid #e5e7eb;
        }

        table tbody tr:hover {
            background-color: #f9fafb;
        }

        table tbody td {
            color: #374151;
            padding: 6px 12px;
        }

        /* Melhorar padding dos selects para não cortar as setas */
        select {
            padding-right: 2.5rem !important;
        }

        /* Remover outline duplo em inputs ativos */
        input:focus,
        textarea:focus,
        select:focus {
            outline: none !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1) !important;
        }

        /* Remover borda dupla externa nos botões */
        button:focus {
            outline: none !important;
        }

        button:focus-visible {
            outline: 2px solid #3b82f6;
            outline-offset: 2px;
        }

        /* Melhorar contraste dos campos de formulário */
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="tel"],
        input[type="date"],
        input[type="time"],
        textarea,
        select {
            border: 1px solid #d1d5db;
            background-color: #ffffff;
            color: #111827;
        }

        input[type="text"]:disabled,
        input[type="email"]:disabled,
        input[type="password"]:disabled,
        input[type="number"]:disabled,
        input[type="tel"]:disabled,
        input[type="date"]:disabled,
        input[type="time"]:disabled,
        textarea:disabled,
        select:disabled {
            background-color: #f3f4f6;
            color: #6b7280;
            cursor: not-allowed;
        }

        /* Labels mais escuros para melhor legibilidade */
        label {
            color: #374151;
            font-weight: 500;
        }

        /* Truncar texto com reticências em múltiplas linhas */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .line-clamp-1 {
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>
</head>
<body class="bg-gray-50">
    <x-menu />

    <!-- Toast Container -->
    <div x-data="{ show: false, message: '', type: '' }"
         x-init="
            @if(session('sucesso'))
                message = '{{ session('sucesso') }}';
                type = 'success';
                show = true;
                setTimeout(() => show = false, 4000);
            @elseif(session('erro'))
                message = '{{ session('erro') }}';
                type = 'error';
                show = true;
                setTimeout(() => show = false, 4000);
            @endif
         "
         x-show="show"
         x-transition:enter="transform ease-out duration-300 transition"
         x-transition:enter-start="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
         x-transition:enter-end="translate-y-0 opacity-100 sm:translate-x-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed top-4 right-4 z-50 max-w-sm w-full"
         style="display: none;">
        <div class="rounded-lg shadow-lg overflow-hidden"
             :class="{
                'bg-green-50 border-l-4 border-green-500': type === 'success',
                'bg-red-50 border-l-4 border-red-500': type === 'error'
             }">
            <div class="p-4">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <i class="fas text-lg"
                           :class="{
                               'fa-check-circle text-green-500': type === 'success',
                               'fa-exclamation-circle text-red-500': type === 'error'
                           }"></i>
                    </div>
                    <div class="ml-3 w-0 flex-1 pt-0.5">
                        <p class="text-sm font-medium"
                           :class="{
                               'text-green-900': type === 'success',
                               'text-red-900': type === 'error'
                           }"
                           x-text="message"></p>
                    </div>
                    <div class="ml-4 flex-shrink-0 flex">
                        <button @click="show = false" class="inline-flex rounded-md focus:outline-none focus:ring-2"
                                :class="{
                                    'text-green-500 hover:text-green-600': type === 'success',
                                    'text-red-500 hover:text-red-600': type === 'error'
                                }">
                            <i class="fas fa-times text-sm"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <main class="container mx-auto px-4 py-8">
        @yield('conteudo')
    </main>

    <script src="https://unpkg.com/imask"></script>
    <script>
        // Menu mobile toggle
        document.getElementById('menu-mobile')?.addEventListener('click', function() {
            const menuConteudo = document.getElementById('menu-mobile-conteudo');
            menuConteudo.classList.toggle('hidden');
        });

        // Máscaras de telefone
        document.addEventListener('DOMContentLoaded', function() {
            const telefoneInputs = document.querySelectorAll('input[name="telefone"]');
            telefoneInputs.forEach(input => {
                IMask(input, {
                    mask: '(00) 00000-0000'
                });
            });
        });
    </script>
</body>
</html>