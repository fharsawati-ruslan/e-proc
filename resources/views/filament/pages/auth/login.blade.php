<x-filament-panels::page.simple>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-slate-100 p-3 sm:p-4">
        <div class="w-full max-w-6xl mx-auto bg-white rounded-2xl shadow-2xl overflow-hidden grid grid-cols-1 lg:grid-cols-2">

            {{-- KIRI: Illustration & Fitur --}}
            <div class="hidden lg:flex flex-col justify-between p-10 bg-gradient-to-br from-blue-50 to-blue-100 relative">
                <div>
                    <div class="flex items-center gap-2 mb-8">
                        <div class="bg-blue-600 rounded-xl p-2">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2a1 1 0 011 1v6h6a1 1 0 110 2h-6v6a1 1 0 11-2 0v-6H5a1 1 0 110-2h6V3a1 1 0 011-1z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-bold text-slate-800 leading-none">e-Proc</p>
                            <p class="text-xs text-blue-600">Hospital Management</p>
                        </div>
                    </div>

                    <h1 class="text-3xl font-bold text-slate-800 mb-3 leading-tight">
                        e-Proc Hospital<br>Management System
                    </h1>
                    <p class="text-slate-500 mb-8">Integrated Procurement Platform for Modern Healthcare</p>

                    <div class="grid grid-cols-2 gap-3">
                        @php
                            $features = [
                                ['icon' => '🛒', 'title' => 'Purchase Request', 'desc' => 'Kelola permintaan barang'],
                                ['icon' => '📋', 'title' => 'Approval Workflow', 'desc' => 'Proses persetujuan terstruktur'],
                                ['icon' => '👥', 'title' => 'Vendor Management', 'desc' => 'Kelola vendor & kontrak'],
                                ['icon' => '📝', 'title' => 'Purchase Order', 'desc' => 'Buat & kelola PO'],
                                ['icon' => '🏬', 'title' => 'Inventory Management', 'desc' => 'Monitor stok & persediaan'],
                                ['icon' => '📊', 'title' => 'Reporting & Analytics', 'desc' => 'Laporan & analisa real-time'],
                            ];
                        @endphp

                        @foreach ($features as $f)
                            <div class="bg-white/70 rounded-xl p-3 flex items-start gap-2">
                                <span class="text-lg">{{ $f['icon'] }}</span>
                                <div>
                                    <p class="text-sm font-semibold text-slate-800 leading-tight">{{ $f['title'] }}</p>
                                    <p class="text-xs text-slate-500">{{ $f['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Illustration SVG custom --}}
                    <div class="mt-6 relative h-56">
                        <svg viewBox="0 0 500 220" class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                            <!-- Ground -->
                            <rect x="0" y="180" width="500" height="40" fill="#dbeafe" />

                            <!-- Hospital Building -->
                            <rect x="150" y="60" width="140" height="130" rx="4" fill="#1e3a8a" />
                            <rect x="160" y="75" width="20" height="20" fill="#93c5fd" />
                            <rect x="190" y="75" width="20" height="20" fill="#93c5fd" />
                            <rect x="220" y="75" width="20" height="20" fill="#93c5fd" />
                            <rect x="250" y="75" width="20" height="20" fill="#93c5fd" />
                            <rect x="160" y="105" width="20" height="20" fill="#93c5fd" />
                            <rect x="190" y="105" width="20" height="20" fill="#93c5fd" />
                            <rect x="220" y="105" width="20" height="20" fill="#93c5fd" />
                            <rect x="250" y="105" width="20" height="20" fill="#93c5fd" />

                            <!-- Cross symbol -->
                            <rect x="205" y="20" width="30" height="80" fill="#ffffff" opacity="0.15"/>
                            <rect x="208" y="35" width="10" height="30" fill="#ffffff" />
                            <rect x="198" y="45" width="30" height="10" fill="#ffffff" />

                            <!-- Truck -->
                            <g transform="translate(30,150)">
                                <rect x="0" y="0" width="50" height="25" rx="3" fill="#f59e0b" />
                                <rect x="50" y="8" width="20" height="17" rx="2" fill="#fbbf24" />
                                <circle cx="12" cy="28" r="6" fill="#1e293b" />
                                <circle cx="58" cy="28" r="6" fill="#1e293b" />
                            </g>

                            <!-- Clipboard with checklist -->
                            <g transform="translate(340,60)">
                                <rect x="0" y="0" width="60" height="80" rx="4" fill="#ffffff" stroke="#1e3a8a" stroke-width="2"/>
                                <rect x="15" y="-6" width="30" height="10" rx="2" fill="#1e3a8a" />
                                <line x1="10" y1="20" x2="50" y2="20" stroke="#93c5fd" stroke-width="3" />
                                <line x1="10" y1="35" x2="50" y2="35" stroke="#93c5fd" stroke-width="3" />
                                <line x1="10" y1="50" x2="40" y2="50" stroke="#93c5fd" stroke-width="3" />
                                <path d="M10 65 l5 5 l10 -10" stroke="#22c55e" stroke-width="3" fill="none" />
                            </g>

                            <!-- Monitor with chart -->
                            <g transform="translate(120,140)">
                                <rect x="0" y="0" width="70" height="45" rx="3" fill="#1e293b" />
                                <rect x="5" y="5" width="60" height="32" fill="#dbeafe" />
                                <rect x="10" y="20" width="6" height="12" fill="#1e3a8a" />
                                <rect x="20" y="15" width="6" height="17" fill="#1e3a8a" />
                                <rect x="30" y="10" width="6" height="22" fill="#1e3a8a" />
                                <rect x="28" y="42" width="14" height="8" fill="#475569" />
                            </g>

                            <!-- Shield lock -->
                            <g transform="translate(300,140)">
                                <path d="M20 0 L40 8 L40 25 Q40 40 20 48 Q0 40 0 25 L0 8 Z" fill="#059669" />
                                <rect x="13" y="20" width="14" height="12" rx="2" fill="#ffffff" />
                                <path d="M16 20 v-4 a4 4 0 0 1 8 0 v4" stroke="#ffffff" stroke-width="2" fill="none" />
                            </g>
                        </svg>
                    </div>
                </div>

                <div
                    x-data="{
                        time: '',
                        date: '',
                        updateClock() {
                            const now = new Date();
                            this.date = now.toLocaleDateString('id-ID', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' });
                            this.time = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false });
                        }
                    }"
                    x-init="updateClock(); setInterval(() => updateClock(), 1000)"
                    class="mt-8 bg-slate-800/90 rounded-xl px-4 py-3 flex items-center justify-between text-white text-sm"
                >
                    <div>
                        <p class="text-xs text-slate-300">System Status</p>
                        <p class="font-semibold text-emerald-400 flex items-center gap-1">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            ONLINE
                        </p>
                    </div>
                    <div class="text-right">
                        <p class="text-xs text-slate-300" x-text="date"></p>
                        <p class="font-semibold" x-text="time + ' WIB'"></p>
                    </div>
                </div>
            </div>

            {{-- KANAN: Form Login --}}
            <div class="flex flex-col justify-center p-6 sm:p-8 lg:p-12">

                {{-- Logo & branding — HANYA TAMPIL DI MOBILE --}}
                <div class="flex lg:hidden items-center gap-2 mb-6 justify-center">
                    <div class="bg-blue-600 rounded-xl p-2">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2a1 1 0 011 1v6h6a1 1 0 110 2h-6v6a1 1 0 11-2 0v-6H5a1 1 0 110-2h6V3a1 1 0 011-1z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-slate-800 leading-none">e-Proc</p>
                        <p class="text-xs text-blue-600">Hospital Management</p>
                    </div>
                </div>

                <h2 class="text-xl sm:text-2xl font-bold text-slate-800 mb-1 text-center lg:text-left">Welcome Back!</h2>
                <p class="text-sm sm:text-base text-slate-500 mb-6 text-center lg:text-left">Sign in to your e-Procurement account</p>

                <x-filament-panels::form wire:submit="authenticate">
                    {{ $this->form }}

                    <x-filament::button
                        type="submit"
                        class="w-full mt-2"
                        size="lg"
                    >
                        Sign In
                    </x-filament::button>
                </x-filament-panels::form>

                <div class="flex items-center gap-3 my-6">
                    <div class="flex-1 h-px bg-slate-200"></div>
                    <span class="text-xs text-slate-400">OR</span>
                    <div class="flex-1 h-px bg-slate-200"></div>
                </div>

                <button type="button" class="w-full border border-slate-300 rounded-lg py-2.5 flex items-center justify-center gap-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    🛡️ Sign in with SSO
                </button>

                <div class="flex flex-wrap items-center justify-center gap-x-3 gap-y-1 mt-6 text-xs text-slate-400 text-center">
                    <span>🔒 Protected by HTTPS</span>
                    <span class="hidden sm:inline">|</span>
                    <span>Role Based Access</span>
                    <span class="hidden sm:inline">|</span>
                    <span>Audit Trail Enabled</span>
                </div>

                <p class="text-center text-xs text-slate-400 mt-8">
                    Version 1.0.0 · © {{ now()->year }} e-Proc Hospital Management System<br>
                    All rights reserved.
                </p>
            </div>
        </div>
    </div>
</x-filament-panels::page.simple>
