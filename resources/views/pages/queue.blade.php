@php
  // Dummy data - nanti bisa diganti dengan data dari database
  $orders = [
    ['id' => 'A1021', 'customer' => 'Alya', 'items' => 'Latte, Croissant', 'placed_at' => '2 min ago', 'status' => 'Waiting'],
    ['id' => 'A1022', 'customer' => 'Rudi', 'items' => 'Americano', 'placed_at' => '5 min ago', 'status' => 'Brewing'],
    ['id' => 'A1023', 'customer' => 'Dewi', 'items' => 'Cappuccino', 'placed_at' => '8 min ago', 'status' => 'Waiting'],
    ['id' => 'A1024', 'customer' => 'Budi', 'items' => 'Espresso', 'placed_at' => '12 min ago', 'status' => 'Ready'],
    ['id' => 'A1025', 'customer' => 'Sinta', 'items' => 'Mocha', 'placed_at' => '15 min ago', 'status' => 'Completed']
  ];

  // Status styles
  $statusStyles = [
    'Waiting' => ['bg' => '#FEF3C7', 'text' => '#92400E', 'border' => '#FDE68A'],
    'Brewing' => ['bg' => '#DBEAFE', 'text' => '#1E40AF', 'border' => '#BFDBFE'],
    'Ready' => ['bg' => '#D1FAE5', 'text' => '#065F46', 'border' => '#A7F3D0'],
    'Completed' => ['bg' => '#E5E7EB', 'text' => '#374151', 'border' => '#D1D5DB']
  ];

  // Next status mapping
  $nextStatus = [
    'Waiting' => 'Brewing',
    'Brewing' => 'Ready',
    'Ready' => 'Completed',
    'Completed' => 'Completed'
  ];

  // Helper function untuk status badge
  function getStatusBadge($status, $statusStyles) {
    $style = $statusStyles[$status] ?? $statusStyles['Waiting'];
    return sprintf(
      '<span style="display:inline-flex;align-items:center;gap:.375rem;padding:.25rem .5rem;border-radius:9999px;font-size:.75rem;font-weight:600;background:%s;color:%s;border:1px solid %s;">%s</span>',
      $style['bg'],
      $style['text'],
      $style['border'],
      htmlspecialchars($status)
    );
  }
@endphp

<!doctype html>
<html lang="{{ str_replace('_','-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Queue Board — Proof of Coffee</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
  <x-layout.navbar />
<main
  class="min-h-screen"
  style="
    --coffee:#6B4F3A;
    min-height:calc(100vh - 64px);
    display:grid;
    place-items:center;
    background-image:linear-gradient(to bottom right, var(--coffee), #ffffff);
    padding-top:2rem;
    padding-bottom:2rem;
  "
>
  <section
    class="w-[92%] max-w-4xl rounded-2xl bg-white shadow-xl border border-black/5 p-6 sm:p-7"
    style="
      width:min(92%,64rem);
      max-width:64rem;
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
        <h1 class="text-lg font-semibold leading-6 text-neutral-900" style="margin:0;font-size:1.125rem;font-weight:600;line-height:1.5;color:#111827;">Queue board</h1>
        <p class="text-sm text-neutral-500" style="margin:0;font-size:.875rem;color:#6b7280;">Track orders and update their status</p>
      </div>
    </header>

    @if(session('status'))
      <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-lg" style="padding:12px;background:#D1FAE5;border:1px solid #A7F3D0;color:#065F46;border-radius:8px;">
        {{ session('status') }}
      </div>
    @endif

    <div class="grid gap-4" style="display:grid;gap:1rem;">
      <div class="grid gap-3" style="display:grid;gap:.75rem;">
        <div class="flex items-center justify-between">
          <h2 class="text-base font-semibold text-neutral-900" style="margin:0;font-size:1rem;font-weight:600;color:#111827;">Live queue</h2>
          <div class="text-sm text-neutral-500" style="font-size:.875rem;color:#6b7280;">
            Updated {{ now()->format('H:i:s') }}
          </div>
        </div>
        <div class="rounded-xl border border-neutral-200 overflow-hidden" style="border-radius:12px;border:1px solid #e5e7eb;overflow:hidden;">
          <table class="w-full text-sm" style="width:100%;font-size:.875rem;border-collapse:separate;border-spacing:0;">
            <thead>
              <tr style="background:#f9fafb;">
                <th class="text-left px-4 py-3 text-neutral-600 font-medium" style="text-align:left;padding:.75rem 1rem;color:#4b5563;font-weight:500;">Order #</th>
                <th class="text-left px-4 py-3 text-neutral-600 font-medium" style="text-align:left;padding:.75rem 1rem;color:#4b5563;font-weight:500;">Customer</th>
                <th class="text-left px-4 py-3 text-neutral-600 font-medium" style="text-align:left;padding:.75rem 1rem;color:#4b5563;font-weight:500;">Items</th>
                <th class="text-left px-4 py-3 text-neutral-600 font-medium" style="text-align:left;padding:.75rem 1rem;color:#4b5563;font-weight:500;">Placed</th>
                <th class="text-left px-4 py-3 text-neutral-600 font-medium" style="text-align:left;padding:.75rem 1rem;color:#4b5563;font-weight:500;">Status</th>
                <th class="text-right px-4 py-3 text-neutral-600 font-medium" style="text-align:right;padding:.75rem 1rem;color:#4b5563;font-weight:500;">Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($orders as $order)
                <tr>
                  <td class="px-4 py-3" style="padding:.75rem 1rem;font-weight:600;color:#111827;">
                    {{ $order['id'] }}
                  </td>
                  <td class="px-4 py-3" style="padding:.75rem 1rem;color:#374151;">
                    {{ $order['customer'] }}
                  </td>
                  <td class="px-4 py-3" style="padding:.75rem 1rem;color:#374151;">
                    {{ $order['items'] }}
                  </td>
                  <td class="px-4 py-3" style="padding:.75rem 1rem;color:#6b7280;">
                    {{ $order['placed_at'] }}
                  </td>
                  <td class="px-4 py-3" style="padding:.75rem 1rem;">
                    {!! getStatusBadge($order['status'], $statusStyles) !!}
                  </td>
                  <td class="px-4 py-3" style="padding:.75rem 1rem;">
                    <div style="display:flex;gap:.5rem;justify-content:flex-end;">
                      <form method="POST" action="{{ route('queue.advance') }}" style="display:inline;">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order['id'] }}">
                        @if($order['status'] !== 'Completed')
                          <button 
                            type="submit"
                            class="rounded-lg px-3 py-1.5 text-sm font-medium bg-neutral-900 text-white" 
                            style="border-radius:8px;padding:.375rem .75rem;background:#111;color:#fff;font-size:.875rem;font-weight:500;border:none;cursor:pointer;"
                          >
                            Next
                          </button>
                        @else
                          <button 
                            type="button"
                            disabled
                            class="rounded-lg px-3 py-1.5 text-sm font-medium bg-neutral-400 text-white" 
                            style="border-radius:8px;padding:.375rem .75rem;background:#9ca3af;color:#fff;font-size:.875rem;font-weight:500;border:none;cursor:not-allowed;opacity:0.6;"
                          >
                            Next
                          </button>
                        @endif
                      </form>
                      <form method="POST" action="{{ route('queue.reset') }}" style="display:inline;">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order['id'] }}">
                        <button 
                          type="submit"
                          class="rounded-lg px-3 py-1.5 text-sm font-medium border border-neutral-300 text-neutral-700 hover:bg-neutral-50" 
                          style="border-radius:8px;padding:.375rem .75rem;border:1px solid #d1d5db;color:#374151;font-size:.875rem;font-weight:500;cursor:pointer;background:white;"
                        >
                          Reset
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>
</main>
</body>
</html>
