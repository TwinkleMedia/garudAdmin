<!-- login.php -->

<div class="min-h-screen flex items-center justify-center bg-gray-100">

  <div class="w-full max-w-md bg-white shadow-xl rounded-xl p-8">

    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
      Admin Login
    </h2>

    <form action="login_process.php" method="POST" class="space-y-5">

      <!-- Username -->
      <div>
        <label class="block text-sm font-medium text-gray-600 mb-1">
          Username
        </label>
        <input
          type="text"
          name="username"
          required
          placeholder="Enter username"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
        >
      </div>

      <!-- Password -->
      <div>
        <label class="block text-sm font-medium text-gray-600 mb-1">
          Password
        </label>
        <input
          type="password"
          name="password"
          required
          placeholder="Enter your password"
          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none"
        >
      </div>

      <!-- Login Button -->
      <button
        type="submit"
        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg transition"
      >
        Login
      </button>

    </form>

  </div>

</div>