<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }} - Community Platform</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />

        <!-- Styles -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
        @endif
    </head>
    <body class="bg-white dark:bg-gray-900 text-gray-900 dark:text-white min-h-screen">
        <!-- Header -->
        <header class="border-b border-gray-200 dark:border-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center">
                        <a href="/" class="text-2xl font-bold text-red-600 dark:text-red-500">
                            Laravel Community
                        </a>
                    </div>
                    @if (Route::has('login'))
                        <nav class="flex items-center gap-4">
                            @auth
                                <a
                                    href="{{ url('/dashboard') }}"
                                    class="inline-block px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition-colors"
                                >
                                    Dashboard
                                </a>
                            @else
                                <a
                                    href="{{ route('login') }}"
                                    class="inline-block px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition-colors"
                                >
                                    Log in
                                </a>

                                @if (Route::has('register'))
                                    <a
                                        href="{{ route('register') }}"
                                        class="inline-block px-4 py-2 text-sm font-medium bg-red-600 dark:bg-red-500 text-white rounded-lg hover:bg-red-700 dark:hover:bg-red-600 transition-colors">
                                        Register
                                    </a>
                                @endif
                            @endauth
                        </nav>
                    @endif
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="text-center">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-gray-900 dark:text-white mb-6">
                    Share Your Laravel
                    <span class="text-red-600 dark:text-red-500">Open Source</span>
                </h1>
                <p class="text-lg sm:text-xl text-gray-600 dark:text-gray-400 max-w-3xl mx-auto mb-12">
                    A community-driven platform where Laravel developers can register using a Laracon QR code and submit their open-source projects to a public directory.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                    <a
                        href="{{ route('register') }}"
                        class="inline-flex items-center px-8 py-3 text-base font-medium text-white bg-red-600 dark:bg-red-500 rounded-lg hover:bg-red-700 dark:hover:bg-red-600 transition-colors"
                    >
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                        </svg>
                        Register with QR Code
                    </a>
                    <a
                        href="#projects"
                        class="inline-flex items-center px-8 py-3 text-base font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-800 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors"
                    >
                        Browse Projects
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="bg-gray-50 dark:bg-gray-800/50 py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="text-center">
                        <div class="text-3xl lg:text-4xl font-bold text-red-600 dark:text-red-500 mb-2">{{ $stats['total_projects'] ?? 0 }}</div>
                        <div class="text-sm text-gray-600 dark:text-gray-400">Projects</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl lg:text-4xl font-bold text-red-600 dark:text-red-500 mb-2">{{ $stats['total_developers'] ?? 0 }}</div>
                        <div class="text-sm text-gray-600 dark:text-gray-400">Developers</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl lg:text-4xl font-bold text-red-600 dark:text-red-500 mb-2">{{ number_format($stats['github_stars'] ?? 0) }}</div>
                        <div class="text-sm text-gray-600 dark:text-gray-400">GitHub Stars</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl lg:text-4xl font-bold text-red-600 dark:text-red-500 mb-2">{{ $stats['active_contributors'] ?? 0 }}</div>
                        <div class="text-sm text-gray-600 dark:text-gray-400">Contributors</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Featured Projects Section -->
        <div id="projects" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="text-center mb-12">
                <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-4">Featured Projects</h2>
                <p class="text-lg text-gray-600 dark:text-gray-400">Discover amazing open-source Laravel projects from our community</p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($featuredProjects as $project)
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6 hover:shadow-lg transition-shadow">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">{{ $project['name'] }}</h3>
                    <p class="text-gray-600 dark:text-gray-400 mb-4" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">{{ $project['description'] }}</p>
                    
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach($project['tags'] as $tag)
                        <span class="px-3 py-1 text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full">
                            {{ $tag }}
                        </span>
                        @endforeach
                    </div>

                    <div class="flex items-center justify-between text-sm text-gray-600 dark:text-gray-400 mb-4">
                        <div class="flex items-center gap-4">
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                </svg>
                                {{ $project['stars'] }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path>
                                </svg>
                                {{ $project['forks'] }}
                            </span>
                        </div>
                        <span class="text-xs">by {{ $project['author'] }}</span>
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ $project['github_url'] }}" target="_blank" class="flex-1 text-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            GitHub
                        </a>
                        @if($project['demo_url'])
                        <a href="{{ $project['demo_url'] }}" target="_blank" class="flex-1 text-center px-4 py-2 text-sm font-medium text-white bg-red-600 dark:bg-red-500 rounded-lg hover:bg-red-700 dark:hover:bg-red-600 transition-colors">
                            Demo
                        </a>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center mt-12">
                <a
                    href="#"
                    class="inline-flex items-center px-6 py-3 text-base font-medium text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-gray-800 rounded-lg hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors"
                >
                    View All Projects
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- How It Works Section -->
        <div class="bg-gray-50 dark:bg-gray-800/50 py-16 lg:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 dark:text-white mb-4">How It Works</h2>
                    <p class="text-lg text-gray-600 dark:text-gray-400">Join our community in three simple steps</p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <div class="text-center">
                        <div class="w-16 h-16 bg-red-600 dark:bg-red-500 rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-4">1</div>
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Register with QR Code</h3>
                        <p class="text-gray-600 dark:text-gray-400">Scan the Laracon QR code to quickly create your account and join the community.</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-red-600 dark:bg-red-500 rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-4">2</div>
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Submit Your Project</h3>
                        <p class="text-gray-600 dark:text-gray-400">Share your open-source Laravel projects with details, links, and tags.</p>
                    </div>
                    <div class="text-center">
                        <div class="w-16 h-16 bg-red-600 dark:bg-red-500 rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-4">3</div>
                        <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Get Discovered</h3>
                        <p class="text-gray-600 dark:text-gray-400">Let other developers discover and contribute to your amazing work.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="border-t border-gray-200 dark:border-gray-800 py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center text-gray-600 dark:text-gray-400">
                    <p class="mb-4">Built with ❤️ by the Laravel community</p>
                    <div class="flex justify-center gap-6">
                        <a href="https://laravel.com" target="_blank" class="hover:text-red-600 dark:hover:text-red-500 transition-colors">Laravel</a>
                        <a href="https://github.com" target="_blank" class="hover:text-red-600 dark:hover:text-red-500 transition-colors">GitHub</a>
                        <a href="https://twitter.com" target="_blank" class="hover:text-red-600 dark:hover:text-red-500 transition-colors">Twitter</a>
                    </div>
                </div>
            </div>
        </footer>
    </body>
</html>
