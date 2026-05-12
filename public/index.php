<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestor de Biblioteca QR</title>
    
    <!-- Librerías Externas -->
    <script defer src="https://unpkg.com/html5-qrcode"></script>
    <script defer src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    
    <!-- TailwindCSS v3 CDN para prototipado rápido y diseño premium -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Configuración personalizada de Tailwind -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#2563eb',
                        secondary: '#475569',
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-out',
                        'slide-up': 'slideUp 0.6s ease-out',
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        slideUp: {
                            '0%': { opacity: '0', transform: 'translateY(20px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' },
                        }
                    }
                }
            }
        }
    </script>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Estilos personalizados para glassmorphism (CSS) -->
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass-panel {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1);
        }
        .dark .glass-panel {
            background: rgba(30, 41, 59, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.3);
        }
        /* Invertir cámara en el eje X */
        #reader video {
            transform: scaleX(-1);
        }
    </style>
</head>
<body class="text-slate-800 dark:text-slate-100 antialiased flex flex-col transition-colors duration-300 min-h-screen relative overflow-x-hidden">

    <!-- Fondo de biblioteca con efecto blur -->
    <div class="fixed inset-0 z-[-1]">
        <div class="absolute inset-0 bg-[url('assets/img/library_background.png')] bg-cover bg-center bg-no-repeat blur-[8px] transform scale-110"></div>
        <!-- Overlay semitransparente para legibilidad -->
        <div class="absolute inset-0 bg-slate-100/60 dark:bg-slate-900/80"></div>
    </div>

    <header class="bg-white/80 dark:bg-slate-900/80 backdrop-blur-md shadow-sm sticky top-0 z-10 transition-all border-b border-transparent dark:border-slate-800">
        <div class="max-w-4xl mx-auto px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3 pr-6">
                <h1 class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-700 to-indigo-600 dark:from-blue-400 dark:to-indigo-300">
                    Digital Book
                </h1>
            </div>
            
            <div class="flex items-center gap-4">
                <!-- Navegación -->
                <nav class="flex gap-2 bg-slate-100 dark:bg-slate-800 p-1 rounded-xl">
                    <button id="nav-scan" class="px-4 py-2 text-sm font-medium rounded-lg bg-transparent text-gray-600 dark:text-gray-300 hover:bg-white dark:hover:bg-slate-700 hover:shadow-sm transition-all duration-300">
                        Escanear Préstamo
                    </button>
                    <button id="nav-gen" class="px-4 py-2 text-sm font-medium rounded-lg bg-blue-600 text-white shadow-md transition-all duration-300">
                        Generar Código
                    </button>
                </nav>

                <!-- Botón Dark Mode -->
                <button id="theme-toggle" class="p-2 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700 transition-colors">
                    <!-- Icono Sol (oculto en modo light) -->
                    <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4.22 3.22a1 1 0 011.415 0l.708.708a1 1 0 01-1.414 1.414l-.708-.708a1 1 0 010-1.414zM18 10a1 1 0 01-1 1h-1a1 1 0 110-2h1a1 1 0 011 1zM13.22 15.22a1 1 0 010 1.415l-.708.708a1 1 0 01-1.414-1.414l.708-.708a1 1 0 011.414 0zM10 18a1 1 0 01-1-1v-1a1 1 0 112 0v1a1 1 0 01-1 1zm-4.22-3.22a1 1 0 01-1.415 0l-.708-.708a1 1 0 011.414-1.414l.708.708a1 1 0 010 1.414zM2 10a1 1 0 011-1h1a1 1 0 110 2H3a1 1 0 01-1-1zm3.22-4.22a1 1 0 010-1.415l.708-.708a1 1 0 011.414 1.414l-.708.708a1 1 0 01-1.414 0zM10 5a5 5 0 100 10 5 5 0 000-10z" clip-rule="evenodd" fill-rule="evenodd"></path></svg>
                    <!-- Icono Luna (oculto en modo dark) -->
                    <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                </button>
            </div>
        </div>
    </header>


    <main class="flex-grow flex items-center justify-center p-6 w-full max-w-4xl mx-auto animate-slide-up">
        <!-- vista:Escaneo -->
        <section id="view-scan" class="hidden w-full max-w-md glass-panel rounded-2xl overflow-hidden transition-all duration-500 transform hover:shadow-2xl">
            <div class="p-7 text-center border-b border-gray-100 dark:border-slate-700/50">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100">Validación de Préstamo</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Apunta la cámara al código QR del libro para registrar el préstamo automáticamente.</p>
            </div>
            
            <div class="p-6 bg-slate-50/50 dark:bg-slate-800/50">
                <div id="reader" class="overflow-hidden rounded-xl border-2 border-dashed border-blue-200 dark:border-blue-900 bg-white dark:bg-slate-900 shadow-inner aspect-square flex items-center justify-center relative">
                    <!-- El scanner se inyecta aquí, ojito -->
                </div>
                
                <div id="scan-result" class="mt-6 p-4 hidden rounded-xl text-center font-medium shadow-sm transition-all duration-300 border dark:border-slate-700">
                    <!-- Mensaje de resultado -->
                </div>
            </div>
        </section>

        <!-- Vista: Generador -->
        <section id="view-gen" class="w-full max-w-md glass-panel rounded-2xl overflow-hidden transition-all duration-500">
            <div class="p-8 text-center border-b border-gray-100 dark:border-slate-700/50">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100">Generar Código QR</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Selecciona un libro del catálogo para generar su etiqueta QR y facilitar el préstamo.</p>
            </div>
            
            <div class="p-8 flex flex-col items-center">
                <div class="w-full relative">
                    <label for="book-select" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Libro disponible</label>
                    <select id="book-select" class="w-full bg-white dark:bg-slate-800 border border-gray-300 dark:border-slate-600 text-gray-900 dark:text-gray-100 text-sm rounded-xl focus:ring-blue-500 focus:border-blue-500 block p-3 shadow-sm appearance-none cursor-pointer transition-all hover:border-blue-400 outline-none">
                        <option value="">-- Cargando libros... --</option>
                    </select>
                    <!-- Custom Arrow -->
                    <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 pt-7 text-gray-500 dark:text-gray-400">
                        <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/></svg>
                    </div>
                </div>

                <!-- Contenedor QR Visual -->
                <div class="mt-10 min-h-[256px] w-full flex items-center justify-center">
                    <div id="qr-container" class="hidden p-6 bg-white rounded-2xl shadow-[0_0_40px_-10px_rgba(37,99,235,0.2)] dark:shadow-[0_0_40px_-10px_rgba(37,99,235,0.05)] border border-blue-50 dark:border-slate-700">
                        <!-- El QR se genera aquí -->
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="py-6 text-center text-sm text-slate-500 dark:text-slate-400 font-medium">
        &copy; sistema hecho con php y JSzzzz.
    </footer>

    <!-- Scripts Propios -->
    <script type="module" src="assets/js/app.js"></script>
</body>
</html>