<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Adi Store</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col">
   
    <header class="bg-gradient-to-r from-purple-600 to-indigo-600 text-white shadow-lg">
        <div class="container mx-auto px-4 py-4 "> <!-- Reduced py-6 to py-4 -->
            <div class="flex items-center justify-between ">
                <a href="index.php" class="text-2xl font-bold">Adi Store</a>
                <nav x-data="{ open: false }" class="relative z-50">
                    <button @click="open = !open" class="md:hidden text-white focus:outline-none">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16m-7 6h7" />
                        </svg>
                    </button>
                    <ul :class="{'block': open, 'hidden': !open}"
                        class="absolute right-0 mt-2 w-48 bg-white text-black rounded-lg shadow-lg md:flex md:space-x-4 md:bg-transparent md:text-white md:static md:w-auto md:mt-0 md:shadow-none">
                        <li><a href="index.php"
                                class="block px-4 py-2 hover:bg-purple-200 md:hover:bg-transparent md:hover:text-purple-200 transition-colors">Home</a>
                        </li>
                        <li><a href="products.php"
                                class="block px-4 py-2 hover:bg-purple-200 md:hover:bg-transparent md:hover:text-purple-200 transition-colors">Products</a>
                        </li>
                        <li><a href="blog.php"
                                class="block px-4 py-2 hover:bg-purple-200 md:hover:bg-transparent md:hover:text-purple-200 transition-colors">Blog</a>
                        </li>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li><a href="wishlist.php"
                                    class="block px-4 py-2 hover:bg-purple-200 md:hover:bg-transparent md:hover:text-purple-200 transition-colors">Wish
                                    List</a></li>
                            <li><a href="cart.php"
                                    class="block px-4 py-2 hover:bg-purple-200 md:hover:bg-transparent md:hover:text-purple-200 transition-colors">Cart</a>
                            </li>
                            <li><a href="logout.php"
                                    class="block px-4 py-2 hover:bg-purple-200 md:hover:bg-transparent md:hover:text-purple-200 transition-colors">Logout</a>
                            </li>
                        <?php else: ?>
                            <li><a href="login.php"
                                    class="block px-4 py-2 hover:bg-purple-200 md:hover:bg-transparent md:hover:text-purple-200 transition-colors">Login</a>
                            </li>
                            <li><a href="register.php"
                                    class="block px-4 py-2 hover:bg-purple-200 md:hover:bg-transparent md:hover:text-purple-200 transition-colors">Register</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="flex-grow container mx-auto px-4 py-8">
        <?php echo $content; ?>
    </main>

    <footer class="bg-gray-800 text-white py-8">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="index.php" class="hover:text-purple-400 transition-colors">Home</a></li>
                        <li><a href="products.php" class="hover:text-purple-400 transition-colors">Products</a></li>
                        <li><a href="about.php" class="hover:text-purple-400 transition-colors">About Us</a></li>
                        <li><a href="contact.php" class="hover:text-purple-400 transition-colors">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Customer Support</h3>
                    <ul class="space-y-2">
                        <li><a href="faq.php" class="hover:text-purple-400 transition-colors">FAQ</a></li>
                        <li><a href="shipping.php" class="hover:text-purple-400 transition-colors">Shipping
                                Information</a></li>
                        <li><a href="returns.php" class="hover:text-purple-400 transition-colors">Returns Policy</a>
                        </li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Connect With Us</h3>
                    <p class="mb-2">Follow us on social media for updates and promotions!</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-white hover:text-purple-400 transition-colors">Facebook</a>
                        <a href="#" class="text-white hover:text-purple-400 transition-colors">Instagram</a>
                        <a href="#" class="text-white hover:text-purple-400 transition-colors">Twitter</a>
                    </div>
                </div>
            </div>
            <div class="mt-8 border-t border-gray-700 pt-8 text-center">
                <p>&copy; 2025 Adi Store. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <div x-data="chatbot()" class="fixed bottom-4 right-4">
        <button @click="open = true" x-show="!open"
            class="bg-purple-600 text-white p-3 rounded-full shadow-lg hover:bg-purple-700 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
            </svg>
        </button>
        <div x-show="open" class="fixed bottom-4 right-4 w-80 bg-white rounded-lg shadow-xl">
            <div class="flex justify-between items-center bg-purple-600 text-white p-4 rounded-t-lg">
                <h3 class="font-semibold">Customer Support</h3>
                <button @click="open = false">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="h-64 overflow-y-auto p-4 space-y-4">
                <template x-for="(message, index) in messages" :key="index">
                    <div class="p-2 border rounded-md"
                        :class="{'bg-gray-100': message.sender === 'user', 'bg-purple-100': message.sender === 'bot'}">
                        <p x-text="message.text"></p>
                    </div>
                </template>
            </div>
            <form @submit.prevent="sendMessage" class="p-4 border-t flex items-center">
                <input type="text" x-model="message" placeholder="Type your message..."
                    class="flex-grow p-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-600">
                <button type="submit"
                    class="ml-2 bg-purple-600 text-white p-2 rounded-full hover:bg-purple-700 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 12h14M12 5l7 7-7 7" />
                    </svg>
                </button>
            </form>
        </div>
    </div>

    <script>
        function chatbot() {
            return {
                open: false,
                message: '',
                messages: [],
                sendMessage() {
                    if (this.message.trim() === '') return;
                    this.messages.push({ text: this.message, sender: 'user' });
                    this.message = '';
                    this.fetchBotResponse();
                },
                async fetchBotResponse() {
                    const response = await fetch('https://api.gemini.com/v1/chatbot', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Authorization': 'Bearer AIzaSyDWQsT_RQb4BZRFntxDbndCiLnRksLiC6U'
                        },
                        body: JSON.stringify({ message: this.messages[this.messages.length - 1].text })
                    });
                    const data = await response.json();
                    this.messages.push({ text: data.reply, sender: 'bot' });
                }
            };
        }
    </script>

</body>

</html>