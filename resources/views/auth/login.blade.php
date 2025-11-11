<x-layout.app title="Sign In - Proof of Coffee">
    <section class="w-[92%] max-w-md rounded-2xl bg-white shadow-xl border border-black/5 p-6 sm:p-7"
        style="
    width:min(92%,28rem);
    max-width:28rem;
    background:#fff;
    border-radius:16px;
    box-shadow:0 10px 15px rgba(0,0,0,.05);
    border:1px solid rgba(0,0,0,.05);
    padding:24px;
  ">
        <header class="mb-6" style="display:flex;align-items:center;gap:.75rem;">
            <img src="{{ asset('images/poc-logo.png') }}" alt="Proof of Coffee" class="h-10 w-10 rounded-md"
                style="height:40px;width:40px;border-radius:8px;">
            <div style="min-width:0;">
                <h1 class="text-lg font-semibold leading-6 text-neutral-900"
                    style="margin:0;font-size:1.125rem;font-weight:600;line-height:1.5;color:#111827;">Welcome back</h1>
                <p class="text-sm text-neutral-500" style="margin:0;font-size:.875rem;color:#6b7280;">Sign in to
                    continue</p>
            </div>
        </header>

        <form method="POST" action="{{ url('/auth/login-otp') }}" class="grid gap-4" aria-label="Sign in form">
            @csrf
            <div class="grid gap-2" style="display:grid;gap:.5rem;">
                <label for="email" class="text-sm font-medium text-neutral-800"
                    style="font-size:.875rem;font-weight:500;color:#1f2937;">Email</label>
                <input id="email" name="email" type="email" placeholder="you@example.com" autocomplete="email"
                    required
                    class="w-full rounded-xl border border-neutral-300 px-3 py-2 text-neutral-900 placeholder-neutral-400 outline-none focus:ring-2 focus:ring-neutral-900/20 focus:border-neutral-900"
                    style="width:100%;border:1px solid #d1d5db;border-radius:12px;padding:.5rem .75rem;color:#111827;">
            </div>

            <button type="submit"
                class="mt-2 w-full rounded-xl cursor-pointer bg-neutral-900 text-white font-semibold py-2.5 hover:opacity-90 active:opacity-80"
                style="margin-top:.5rem;width:100%;border-radius:12px;background:#111;color:#fff;font-weight:600;padding:.625rem 1rem;">
                Sign in
            </button>
        </form>

        <div class="text-xs text-center mt-4 font-medium">Powered by <a href="https://xellar.co" target="_blank"
                class="hover:underline">Xellar</a>
        </div>
    </section>
</x-layout.app>
