<x-app-layout>
    <div class="py-12 bg-gray-50 dark:bg-gray-900 min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="bg-green-100 dark:bg-green-900 border-l-4 border-green-500 text-green-700 dark:text-green-300 p-4 rounded-lg shadow-md mb-6" role="alert">
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <strong class="font-bold">Succès !</strong>
                        <span class="block sm:inline ml-2">{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 p-8 rounded-3xl shadow-2xl">
                <h1 class="text-3xl lg:text-4xl font-extrabold mb-4 text-center text-gray-900 dark:text-white leading-tight">
                    Acheter : <br class="sm:hidden">{{ $edition->title }}
                </h1>
                <p class="text-gray-600 dark:text-gray-400 text-center mb-8">
                    Veuillez envoyer votre preuve de paiement pour valider votre achat.
                </p>

                <form action="{{ route('editions.purchase.store', ['slug' => $edition->slug]) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-6">
                        <label for="whatsapp_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <div class="flex items-center">
                                <!-- WhatsApp icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M12.0001 0C5.37255 0 0 5.37255 0 12.0001C0 14.2882 0.612141 16.5161 1.77797 18.5202L0.0617351 23.9383L5.47976 22.2221C7.48386 23.3879 9.71181 24 12.0001 24C18.6274 24 24 18.6274 24 12.0001C24 5.37255 18.6274 0 12.0001 0ZM18.423 15.6521C18.2573 16.3263 17.1517 16.8924 16.5057 17.025C15.8601 17.1576 15.1118 17.2001 14.5126 17.0145C13.9135 16.8291 13.0645 16.4807 12.0732 16.0357C10.1583 15.1762 8.71801 13.8052 7.73145 11.9686C7.2864 10.9773 6.93798 10.1283 6.75253 9.52923C6.5669 8.93006 6.60943 8.18181 6.74211 7.5358C6.87479 6.88979 7.44093 5.78426 8.11508 5.61864C8.78923 5.4529 9.39053 5.44199 9.94823 5.56846C10.4385 5.67923 10.7441 5.75945 11.0267 6.42502L11.758 8.15121C11.8385 8.35123 11.9427 8.57143 11.854 8.79092C11.7651 9.01041 11.4595 9.38914 11.2335 9.60565C11.0076 9.82216 10.8225 9.97235 10.6477 10.1617C10.4727 10.3512 10.3168 10.5113 10.4913 10.8359C10.6659 11.1606 11.2933 12.1932 12.1866 12.9868C13.0801 13.7803 14.0538 14.159 14.3639 14.2854C14.674 14.4117 14.9392 14.3756 15.1248 14.1611C15.3102 13.9468 15.7196 13.5683 15.9455 13.3518C16.1714 13.1354 16.5492 13.0475 16.8596 13.1741L18.4907 13.8824C19.1563 14.1537 19.4678 14.3039 19.5786 14.5947C19.6892 14.8856 19.6823 15.4222 18.423 15.6521Z" />
                                </svg>
                                Numéro WhatsApp :
                            </div>
                        </label>
                        <input type="text" name="whatsapp_number" id="whatsapp_number" value="{{ old('whatsapp_number') }}" required
                               class="mt-1 block w-full rounded-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 transition-colors duration-200 px-4 py-2">
                        @error('whatsapp_number')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-8">
                        <label for="payment_screenshot" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            <div class="flex items-center">
                                <!-- File upload icon -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                                Preuve de paiement (capture d'écran) :
                            </div>
                        </label>
                        <input type="file" name="payment_screenshot" id="payment_screenshot" required
                               class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-6 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 dark:file:bg-blue-900 file:text-blue-700 dark:file:text-blue-300 hover:file:bg-blue-100 dark:hover:file:bg-blue-800 cursor-pointer transition-colors duration-200">
                        @error('payment_screenshot')
                            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-center">
                        <button type="submit" class="w-full inline-flex justify-center items-center px-8 py-3 border border-transparent text-base font-bold rounded-full shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200 transform hover:scale-105">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                            Envoyer la preuve de paiement
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
