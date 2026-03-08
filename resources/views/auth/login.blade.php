<x-guest-layout>

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8 transition-all duration-300 hover:shadow-2xl">


        <h2 class="text-3xl font-extrabold text-center text-gray-800 mb-6 tracking-tight">
            Login
        </h2>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4 text-green-600 text-center" :status="session('status')" />

        <!-- Validation Errors -->
        <x-input-error :messages="$errors->all()" class="mb-4 text-red-600 text-center" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- ID -->
            <div class="mb-5">
                <x-input-label for="password" :value="__('ID')" class="font-medium text-gray-700" />
                <x-text-input id="password"
                    class="mt-2 block w-full rounded-xl border-gray-300 shadow-sm focus:ring-indigo-400 focus:border-indigo-400 transition duration-300"
                    type="password" name="password" required placeholder="Masukkan ID" />
            </div>

            <!-- Token Perusahaan -->
            <div class="mb-5">
                <x-input-label for="token" :value="__('Token')" class="font-medium text-gray-700" />
                <x-text-input id="token"
                    class="mt-2 block w-full rounded-xl border-gray-300 shadow-sm focus:ring-indigo-400 focus:border-indigo-400 transition duration-300"
                    type="text" name="token" required placeholder="Masukkan token" autofocus />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center mb-6">
                <input id="remember_me" type="checkbox"
                    class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-400 transition duration-300"
                    name="remember">
                <label for="remember_me" class="ml-2 text-sm text-gray-600">Remember me</label>
            </div>

            <!-- Submit Button -->
            <div class="flex flex-col space-y-3">
                <x-primary-button
                    class="w-full py-3 text-lg font-semibold rounded-xl bg-gradient-to-r from-indigo-500 to-indigo-600 hover:from-indigo-600 hover:to-indigo-700 text-white shadow-md hover:shadow-lg transition duration-300">
                    {{ __('Log in') }}
                </x-primary-button>

                {{-- Uncomment jika ingin forgot password --}}
                {{-- <a class="text-sm text-indigo-600 hover:text-indigo-800 text-center underline"
                        href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a> --}}
            </div>

        </form>
        <br><br>
        <div class="card" style="color:rgb(138, 137, 136);">
            <small>

                <span>Login Admin : <br>
                    <b>Token : 7Xw4t6Jq5iiuJOetcUPn </b> <br>
                    <b>ID : ADMINext50</b>
                </span>
                <br>
                <span>Login User : <br>
                    <b>Token : q4eas6OZL8XEO4vlL71t </b> <br>
                    <b>ID : PRKSext50</b>
                </span>
            </small>
        </div>
    </div>
</x-guest-layout>
