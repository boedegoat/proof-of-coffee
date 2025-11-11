<x-layout.app title="Verify OTP - Proof of Coffee">
    <div class="flex items-center justify-center x-4">
        <div class="w-full max-w-md bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center gap-3 mb-6">
                <img src="/images/poc-logo.png" alt="Proof of Coffee" class="h-10 w-10 rounded">
                <div>
                    <h1 class="text-xl font-semibold">Verify OTP</h1>
                    <p class="text-sm text-gray-500">Enter the six-digit code sent to your email</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="mb-4 rounded-md bg-red-50 p-3 text-sm text-red-700 border border-red-200">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <?php
            $verificationToken = request()->query('verificationToken') ?? old('verificationToken');
            ?>

            <form method="POST" action="/auth/verify-otp" class="space-y-5" novalidate>
                @csrf
                <input type="hidden" name="verificationToken" value="{{ $verificationToken }}">

                <div class="grid gap-2" style="display:grid;gap:.5rem;">
                    <label for="otp" class="block text-sm font-medium text-gray-700 mb-1">One-Time Password</label>
                    <input id="otp" name="otp" type="text" inputmode="numeric" pattern="[0-9]{6}"
                        maxlength="6" placeholder="______" value="{{ old('otp') }}"
                        class="w-full rounded-md border border-gray-300 px-3 py-2 text-center tracking-widest text-lg placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                        required />
                    <p class="mt-2 text-xs text-gray-500">Enter exactly 6 digits.</p>
                    <button type="submit"
                        class="mt-2 w-full rounded-xl bg-neutral-900 text-white font-semibold py-2.5 hover:opacity-90 active:opacity-80"
                        style="margin-top:.5rem;width:100%;border-radius:12px;background:#111;color:#fff;font-weight:600;padding:.625rem 1rem;">
                        Verify
                    </button>
                </div>

            </form>

            <div class="mt-6 text-center">
                <a href="/login" class="text-sm text-gray-500 hover:text-gray-700">Back to login</a>
            </div>

            <div class="text-xs text-center mt-4 font-medium">Powered by <a href="https://xellar.co" target="_blank"
                    class="hover:underline">Xellar</a>
            </div>
        </div>
    </div>
</x-layout.app>
