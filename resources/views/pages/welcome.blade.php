<x-layout.app title="Welcome">
    <section class="py-12 px-4 sm:px-6">
        <div class="max-w-xl mx-auto bg-white border border-[#E0DEDB] rounded-2xl p-6 space-y-6">
            <div class="space-y-2 text-center">
                <p class="text-xs uppercase tracking-[0.1em] text-[#8C7C73]">Complete profile</p>
                <h1 class="text-3xl font-serif font-semibold text-[#2F241E]">Welcome to Proof of Coffee</h1>
                <p class="text-sm text-[#6C625B]">Tell us who you are so we can personalize your rewards.</p>
            </div>

            <form method="POST" action="{{ route('welcome.store') }}" class="space-y-4">
                @csrf
                <div class="space-y-1.5">
                    <label for="name" class="text-sm font-medium text-[#2F241E]">Full name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name !== 'guest' ? $user->name : '') }}"
                        class="w-full rounded-xl border border-[#E0DEDB] px-4 py-2.5 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C37D4F]"
                        placeholder="e.g., Maya Pradana" required>
                    @error('name')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-1.5">
                    <label for="phone_number" class="text-sm font-medium text-[#2F241E]">Phone number</label>
                    <input type="tel" id="phone_number" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}"
                        class="w-full rounded-xl border border-[#E0DEDB] px-4 py-2.5 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C37D4F]"
                        placeholder="+62 812 1234 5678" required>
                    @error('phone_number')
                        <p class="text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full rounded-full bg-[#37322F] text-white font-semibold py-3 hover:opacity-90 transition">
                    Save and continue
                </button>
            </form>
        </div>
    </section>
</x-layout.app>


