<x-layout.app title="Profile">
    <section class="py-10 px-4 sm:px-6">
        <div class="max-w-2xl mx-auto space-y-6">
            <div class="bg-white border border-[#E0DEDB] rounded-2xl p-6 space-y-4">
                <div>
                    <p class="text-xs uppercase tracking-[0.1em] text-[#8C7C73]">Account</p>
                    <h1 class="text-3xl font-serif font-semibold text-[#2F241E]">Profile Settings</h1>
                    <p class="text-sm text-[#6C625B]">Keep your contact info up to date to receive pickup updates.</p>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label for="name" class="text-sm font-medium text-[#2F241E]">Full name</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                                class="w-full rounded-xl border border-[#E0DEDB] px-4 py-2.5 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C37D4F]"
                                required>
                            @error('name')
                                <p class="text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label for="phone_number" class="text-sm font-medium text-[#2F241E]">Phone number</label>
                            <input type="tel" id="phone_number" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}"
                                class="w-full rounded-xl border border-[#E0DEDB] px-4 py-2.5 text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[#C37D4F]"
                                required>
                            @error('phone_number')
                                <p class="text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-sm font-medium text-[#2F241E]">Email</label>
                        <input type="email" value="{{ $user->email }}" disabled
                            class="w-full rounded-xl border border-[#E0DEDB] bg-[#F7F4F1] px-4 py-2.5 text-sm text-[#6C625B]">
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-sm font-medium text-[#2F241E]">Wallet address</label>
                        <div class="flex items-center gap-2">
                            <input type="text" value="{{ $user->wallet_address }}" disabled
                                class="flex-1 rounded-xl border border-[#E0DEDB] bg-[#F7F4F1] px-4 py-2.5 text-sm text-[#6C625B] font-mono truncate">
                            <button type="button" onclick="navigator.clipboard.writeText('{{ $user->wallet_address }}')"
                                class="px-3 py-2 rounded-xl border border-[#E0DEDB] text-sm text-[#37322F] hover:bg-[#F7F4F1]">
                                Copy
                            </button>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3 pt-2">
                        <button type="submit"
                            class="rounded-full bg-[#37322F] text-white font-semibold px-6 py-2.5 hover:opacity-90">
                            Save changes
                        </button>
                        <a href="{{ route('orders.history') }}"
                            class="rounded-full border border-[#E0DEDB] text-[#37322F] px-6 py-2.5 hover:bg-[#F7F4F1]">
                            Back to orders
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-layout.app>


