@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="flex justify-center items-center min-h-screen bg-gradient-to-br from-pink-50 via-pink-50 to-pink-100">
    <div class="bg-white p-10 rounded-2xl shadow-2xl w-full max-w-md">
        <h2 class="text-3xl font-bold mb-8 text-center text-pink-700">Selamat Datang!</h2>
        
        <form onsubmit="login(event)" class="space-y-6">
            <div>
                <label for="username" class="block text-gray-700 font-semibold mb-1">Username</label>
                <input type="text" id="username" placeholder="Masukkan username" 
                    class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-pink-400 focus:outline-none transition" required />
            </div>

            <div>
                <label for="password" class="block text-gray-700 font-semibold mb-1">Password</label>
                <input type="password" id="password" placeholder="Masukkan password" 
                    class="w-full px-4 py-3 border rounded-xl focus:ring-2 focus:ring-pink-400 focus:outline-none transition" required />
            </div>

            <button type="submit" 
                class="w-full bg-pink-700 hover:bg-pink-800 text-white py-3 rounded-xl font-semibold transition transform hover:scale-105">
                Masuk
            </button>
        </form>

        <p class="mt-6 text-center text-gray-500 text-sm">
            Gunakan username <span class="font-bold">admin</span> dan password <span class="font-bold">123</span> untuk login
        </p>
    </div>
</div>
@endsection

@section('javascriptdata')
<script>
function login(event) {
    event.preventDefault(); // 🔹 wajib biar tidak reload halaman

    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();

    if (username === "admin" && password === "123") {
        localStorage.setItem("auth", JSON.stringify({ isLogin: true }));
        window.location.href = "{{ route('data') }}";
    } else {
        alert("Login gagal, coba lagi!");
    }
}
</script>
@endsection