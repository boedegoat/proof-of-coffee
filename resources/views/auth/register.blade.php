<!doctype html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Register — Proof of Coffee</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
<main
  class="min-h-screen"
  style="
    --coffee:#6B4F3A;
    min-height:100vh;
    display:grid;
    place-items:center;
    background-image:linear-gradient(to bottom right, var(--coffee), #ffffff);
  "
>
  <section
    class="w-[92%] max-w-md rounded-2xl bg-white shadow-xl border border-black/5 p-6 sm:p-7"
    style="
      width:min(92%,28rem);
      max-width:28rem;
      background:#fff;
      border-radius:16px;
      box-shadow:0 10px 15px rgba(0,0,0,.05);
      border:1px solid rgba(0,0,0,.05);
      padding:24px;
    "
  >
    <header class="mb-6" style="display:flex;align-items:center;gap:.75rem;">
      <img src="{{ asset('images/poc-logo.png') }}" alt="Proof of Coffee" class="h-10 w-10 rounded-md" style="height:40px;width:40px;border-radius:8px;">
      <div style="min-width:0;">
        <h1 class="text-lg font-semibold leading-6 text-neutral-900" style="margin:0;font-size:1.125rem;font-weight:600;line-height:1.5;color:#111827;">Create your account</h1>
        <p class="text-sm text-neutral-500" style="margin:0;font-size:.875rem;color:#6b7280;">Join Proof of Coffee</p>
      </div>
      <div class="ml-auto" style="margin-left:auto;display:flex;gap:.5rem;">
        <a href="{{ url('/login') }}"
           class="inline-flex items-center justify-center rounded-lg px-3 py-1.5 text-sm font-medium border border-neutral-200 text-neutral-700 hover:bg-neutral-50"
           style="display:inline-flex;align-items:center;justify-content:center;border-radius:8px;padding:.375rem .75rem;border:1px solid #e5e7eb;color:#374151;font-size:.875rem;font-weight:500;">
          Sign in
        </a>
        <a href="{{ url('/register') }}"
           class="inline-flex items-center justify-center rounded-lg px-3 py-1.5 text-sm font-medium bg-neutral-900 text-white"
           style="display:inline-flex;align-items:center;justify-content:center;border-radius:8px;padding:.375rem .75rem;background:#111;color:#fff;font-size:.875rem;font-weight:500;">
          Register
        </a>
      </div>
    </header>

    <form method="POST" action="{{ url('/register') }}" class="grid gap-4" aria-label="Register form">
      @csrf
      <div class="grid gap-2" style="display:grid;gap:.5rem;">
        <label for="name" class="text-sm font-medium text-neutral-800" style="font-size:.875rem;font-weight:500;color:#1f2937;">Name</label>
        <input id="name" name="name" type="text" autocomplete="name" required
               class="w-full rounded-xl border border-neutral-300 px-3 py-2 text-neutral-900 placeholder-neutral-400 outline-none focus:ring-2 focus:ring-neutral-900/20 focus:border-neutral-900"
               style="width:100%;border:1px solid #d1d5db;border-radius:12px;padding:.5rem .75rem;color:#111827;">
      </div>

      <div class="grid gap-2" style="display:grid;gap:.5rem;">
        <label for="email" class="text-sm font-medium text-neutral-800" style="font-size:.875rem;font-weight:500;color:#1f2937;">Email</label>
        <input id="email" name="email" type="email" autocomplete="email" required
               class="w-full rounded-xl border border-neutral-300 px-3 py-2 text-neutral-900 outline-none focus:ring-2 focus:ring-neutral-900/20 focus:border-neutral-900"
               style="width:100%;border:1px solid #d1d5db;border-radius:12px;padding:.5rem .75rem;color:#111827;">
      </div>

      <div class="grid gap-2" style="display:grid;gap:.5rem;">
        <label for="password" class="text-sm font-medium text-neutral-800" style="font-size:.875rem;font-weight:500;color:#1f2937;">Password</label>
        <input id="password" name="password" type="password" autocomplete="new-password" required
               class="w-full rounded-xl border border-neutral-300 px-3 py-2 text-neutral-900 outline-none focus:ring-2 focus:ring-neutral-900/20 focus:border-neutral-900"
               style="width:100%;border:1px solid #d1d5db;border-radius:12px;padding:.5rem .75rem;color:#111827;">
      </div>

      <button type="submit"
              class="mt-2 w-full rounded-xl bg-neutral-900 text-white font-semibold py-2.5 hover:opacity-90 active:opacity-80"
              style="margin-top:.5rem;width:100%;border-radius:12px;background:#111;color:#fff;font-weight:600;padding:.625rem 1rem;">
        Create account
      </button>
    </form>

    <div class="mt-5 text-center text-sm text-neutral-500" style="margin-top:1.25rem;text-align:center;font-size:.875rem;color:#6b7280;">
      Already have an account?
      <a href="{{ url('/login') }}"
         class="underline underline-offset-4 decoration-neutral-400 hover:decoration-neutral-900 text-neutral-900"
         style="color:#111827;text-decoration:underline;text-underline-offset:4px;">
        Sign in
      </a>
    </div>
  </section>
</main>
</body>
</html>
