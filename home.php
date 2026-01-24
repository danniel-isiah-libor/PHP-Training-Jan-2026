<?php $pageTitle = 'Home'; ?>
<?php include 'includes/header.php'; ?>

<!-- Main Content -->
<main class="py-8">
    <div class="container mx-auto px-4 max-w-7xl">
        <!-- Hero Section -->
        <div class="grid grid-cols-12 gap-4 mb-8">
            <div class="col-span-12">
                <div class="bg-gradient-to-r from-blue-500 to-blue-700 text-white rounded-lg shadow-xl p-8 md:p-12">
                    <h1 class="text-4xl md:text-5xl font-bold mb-4">Welcome to PHP Training</h1>
                    <p class="text-xl mb-6">Master PHP programming with hands-on examples and practical exercises</p>
                    <a href="register.php" class="inline-block bg-white text-blue-600 px-6 py-3 rounded-md font-semibold hover:bg-gray-100 transition-colors">Get Started</a>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="grid grid-cols-12 gap-6 mb-8">
            <div class="col-span-12">
                <h2 class="text-3xl font-bold text-gray-800 mb-6">What You'll Learn</h2>
            </div>

            <div class="col-span-12 md:col-span-4">
                <div class="bg-white rounded-lg shadow-md p-6 h-full hover:shadow-lg transition-shadow">
                    <div class="text-blue-600 text-4xl mb-4">📚</div>
                    <h3 class="text-xl font-bold mb-3">Core Concepts</h3>
                    <p class="text-gray-600">Variables, arrays, strings, numbers, and constants - master the fundamentals of PHP programming.</p>
                </div>
            </div>

            <div class="col-span-12 md:col-span-4">
                <div class="bg-white rounded-lg shadow-md p-6 h-full hover:shadow-lg transition-shadow">
                    <div class="text-blue-600 text-4xl mb-4">🔄</div>
                    <h3 class="text-xl font-bold mb-3">Control Flow</h3>
                    <p class="text-gray-600">Learn conditionals, switch statements, loops, and control structures to build dynamic applications.</p>
                </div>
            </div>

            <div class="col-span-12 md:col-span-4">
                <div class="bg-white rounded-lg shadow-md p-6 h-full hover:shadow-lg transition-shadow">
                    <div class="text-blue-600 text-4xl mb-4">⚡</div>
                    <h3 class="text-xl font-bold mb-3">Functions & Scope</h3>
                    <p class="text-gray-600">Understand functions, scopes, and code organization for maintainable and reusable code.</p>
                </div>
            </div>
        </div>

        <!-- Topics Overview -->
        <div class="grid grid-cols-12 gap-4">
            <div class="col-span-12">
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Course Topics</h2>
                    <div class="grid grid-cols-12 gap-3">
                        <div class="col-span-12 sm:col-span-6 lg:col-span-3">
                            <a href="topics/01-variables.php" class="block p-3 bg-blue-50 rounded hover:bg-blue-100 transition-colors">
                                <span class="font-semibold text-blue-600">01. Variables</span>
                            </a>
                        </div>
                        <div class="col-span-12 sm:col-span-6 lg:col-span-3">
                            <a href="topics/02-arrays.php" class="block p-3 bg-blue-50 rounded hover:bg-blue-100 transition-colors">
                                <span class="font-semibold text-blue-600">02. Arrays</span>
                            </a>
                        </div>
                        <div class="col-span-12 sm:col-span-6 lg:col-span-3">
                            <a href="topics/03-strings.php" class="block p-3 bg-blue-50 rounded hover:bg-blue-100 transition-colors">
                                <span class="font-semibold text-blue-600">03. Strings</span>
                            </a>
                        </div>
                        <div class="col-span-12 sm:col-span-6 lg:col-span-3">
                            <a href="topics/04-numbers.php" class="block p-3 bg-blue-50 rounded hover:bg-blue-100 transition-colors">
                                <span class="font-semibold text-blue-600">04. Numbers</span>
                            </a>
                        </div>
                        <div class="col-span-12 sm:col-span-6 lg:col-span-3">
                            <a href="topics/05-constants.php" class="block p-3 bg-blue-50 rounded hover:bg-blue-100 transition-colors">
                                <span class="font-semibold text-blue-600">05. Constants</span>
                            </a>
                        </div>
                        <div class="col-span-12 sm:col-span-6 lg:col-span-3">
                            <a href="topics/06-conditionals.php" class="block p-3 bg-blue-50 rounded hover:bg-blue-100 transition-colors">
                                <span class="font-semibold text-blue-600">06. Conditionals</span>
                            </a>
                        </div>
                        <div class="col-span-12 sm:col-span-6 lg:col-span-3">
                            <a href="topics/07-switch.php" class="block p-3 bg-blue-50 rounded hover:bg-blue-100 transition-colors">
                                <span class="font-semibold text-blue-600">07. Switch</span>
                            </a>
                        </div>
                        <div class="col-span-12 sm:col-span-6 lg:col-span-3">
                            <a href="topics/08-loops.php" class="block p-3 bg-blue-50 rounded hover:bg-blue-100 transition-colors">
                                <span class="font-semibold text-blue-600">08. Loops</span>
                            </a>
                        </div>
                        <div class="col-span-12 sm:col-span-6 lg:col-span-3">
                            <a href="topics/09-functions.php" class="block p-3 bg-blue-50 rounded hover:bg-blue-100 transition-colors">
                                <span class="font-semibold text-blue-600">09. Functions</span>
                            </a>
                        </div>
                        <div class="col-span-12 sm:col-span-6 lg:col-span-3">
                            <a href="topics/10-scopes.php" class="block p-3 bg-blue-50 rounded hover:bg-blue-100 transition-colors">
                                <span class="font-semibold text-blue-600">10. Scopes</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>