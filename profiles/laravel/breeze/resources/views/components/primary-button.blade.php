<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-ugm-biru border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-ugm-biru-gelap focus:bg-ugm-biru-gelap active:bg-ugm-biru-gelap focus:outline-none focus:ring-2 focus:ring-ugm-biru focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
