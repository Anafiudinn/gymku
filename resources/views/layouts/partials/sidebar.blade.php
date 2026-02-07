<aside id="sidebarMenu"
    class="sidebar-transition fixed top-0 left-0 z-50 h-screen w-64 bg-gym-sidebar border-r border-slate-800 flex flex-col -translate-x-full lg:translate-x-0">

    <!-- Header -->
    <div class="h-14 flex items-center justify-between px-4 border-b border-slate-800 shrink-0">
        <div class="flex items-center gap-2.5 shrink-0">
            <div class="bg-gym-primary p-1.5 rounded-lg shadow-lg shadow-blue-500/20">
                <i data-lucide="dumbbell" class="text-white w-4 h-4"></i>
            </div>
            <span id="brandText" class="text-white font-bold text-lg tracking-tight sidebar-content">GYM<span
                    class="text-gym-primary">PRO</span></span>
        </div>
        <button onclick="toggleSidebar()"
            class="hidden lg:flex p-1 rounded-md hover:bg-slate-800 text-slate-400 transition-colors">
            <i data-lucide="panel-left-close" class="w-4 h-4"></i>
        </button>
    </div>

    <!-- Menu -->
    <div class="flex-1 overflow-y-auto custom-scrollbar p-2 space-y-0.5">

        <!-- Dashboard -->
        <a href="#"
            class="nav-link active flex items-center gap-2.5 px-3 py-2 rounded-lg text-sm font-medium transition-all group">
            <i data-lucide="layout-grid" class="w-4 h-4 shrink-0"></i>
            <span class="sidebar-content">Dashboard</span>
        </a>

        <!-- Divider -->
        <div class="h-px bg-slate-800 my-2"></div>

        <!-- Manajemen -->
        <div class="menu-group">
            <button onclick="toggleMenuGroup('management')"
                class="w-full flex items-center justify-between px-3 py-1.5 text-slate-500 hover:text-slate-300 text-xs font-semibold uppercase tracking-wide transition-colors">
                <span class="sidebar-content">Manajemen</span>
                <i data-lucide="chevron-down" class="w-3 h-3 sidebar-content transition-transform"
                    id="icon-management"></i>
            </button>
            <div id="menu-management" class="space-y-0.5 mt-0.5">
                <a href="{{ route('admin.instructors.index') }}"
                    class="nav-link flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 text-sm font-medium transition-all group">
                    <i data-lucide="user-cog"
                        class="w-4 h-4 shrink-0 transition-colors group-hover:text-gym-primary"></i>
                    <span class="sidebar-content">Instruktur</span>
                </a>
                <a href="{{ route('admin.members.index') }}"
                    class="nav-link flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 text-sm font-medium transition-all group">
                    <i data-lucide="users" class="w-4 h-4 shrink-0 transition-colors group-hover:text-gym-primary"></i>
                    <span class="sidebar-content">Member</span>
                </a>
            </div>
        </div>

        <!-- Transaksi -->
        <div class="menu-group">
            <button onclick="toggleMenuGroup('transaction')"
                class="w-full flex items-center justify-between px-3 py-1.5 text-slate-500 hover:text-slate-300 text-xs font-semibold uppercase tracking-wide transition-colors">
                <span class="sidebar-content">Transaksi</span>
                <i data-lucide="chevron-down" class="w-3 h-3 sidebar-content transition-transform"
                    id="icon-transaction"></i>
            </button>
            <div id="menu-transaction" class="space-y-0.5 mt-0.5">
                <a href="#"
                    class="nav-link flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 text-sm font-medium transition-all group">
                    <i data-lucide="shopping-cart"
                        class="w-4 h-4 shrink-0 transition-colors group-hover:text-gym-primary"></i>
                    <span class="sidebar-content">Semua</span>
                </a>
                <a href="{{ route('admin.transactions.member.index') }}"
                    class="nav-link flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 text-sm font-medium transition-all group">
                    <i data-lucide="credit-card"
                        class="w-4 h-4 shrink-0 transition-colors group-hover:text-gym-primary"></i>
                    <span class="sidebar-content">Paket Member (Onsite)</span>
                </a>
                <a href="{{ route('admin.transactions.daily.create') }}"
                    class="nav-link flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 text-sm font-medium transition-all group">
                    <i data-lucide="user-check"
                        class="w-4 h-4 shrink-0 transition-colors group-hover:text-gym-primary"></i>
                    <span class="sidebar-content">Tamu Harian</span>
                </a>
                <a href="{{ route('admin.transactions.online.index') }}"
                    class="nav-link flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 text-sm font-medium transition-all group">
                    <i data-lucide="globe" class="w-4 h-4 shrink-0 transition-colors group-hover:text-gym-primary"></i>
                    <span class="sidebar-content">Online Booking</span>
                </a>
            </div>
        </div>

        <!-- Kehadiran -->
        <div class="menu-group">
            <button onclick="toggleMenuGroup('attendance')"
                class="w-full flex items-center justify-between px-3 py-1.5 text-slate-500 hover:text-slate-300 text-xs font-semibold uppercase tracking-wide transition-colors">
                <span class="sidebar-content">Kehadiran</span>
                <i data-lucide="chevron-down" class="w-3 h-3 sidebar-content transition-transform"
                    id="icon-attendance"></i>
            </button>
            <div id="menu-attendance" class="space-y-0.5 mt-0.5">
                <a href="{{ route('admin.visits.index') }}"
                    class="nav-link flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 text-sm font-medium transition-all group">
                    <i data-lucide="check-square"
                        class="w-4 h-4 shrink-0 transition-colors group-hover:text-gym-primary"></i>
                    <span class="sidebar-content">Quick Absen</span>
                </a>
                <a href="{{ route('admin.pt_sessions.index') }}"
                    class="nav-link flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 text-sm font-medium transition-all group">
                    <i data-lucide="activity"
                        class="w-4 h-4 shrink-0 transition-colors group-hover:text-gym-primary"></i>
                    <span class="sidebar-content">Latihan PT</span>
                </a>
            </div>
        </div>

        <!-- Seting Paket -->
        <div class="menu-group">
            <button onclick="toggleMenuGroup('packages')"
                class="w-full flex items-center justify-between px-3 py-1.5 text-slate-500 hover:text-slate-300 text-xs font-semibold uppercase tracking-wide transition-colors">
                <span class="sidebar-content">Setting Paket</span>
                <i data-lucide="chevron-down" class="w-3 h-3 sidebar-content transition-transform"
                    id="icon-packages"></i>
            </button>
            <div id="menu-packages" class="space-y-0.5 mt-0.5">
                <a href="{{ route('admin.membership-packages.index') }}"
                    class="nav-link flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 text-sm font-medium transition-all group">
                    <i data-lucide="package"
                        class="w-4 h-4 shrink-0 transition-colors group-hover:text-gym-primary"></i>
                    <span class="sidebar-content">Membership</span>
                </a>
                <a href="{{ route('admin.pt-packages.index') }}"
                    class="nav-link flex items-center gap-2.5 px-3 py-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 text-sm font-medium transition-all group">
                    <i data-lucide="dumbbell"
                        class="w-4 h-4 shrink-0 transition-colors group-hover:text-gym-primary"></i>
                    <span class="sidebar-content">Personal Training</span>
                </a>
            </div>
        </div>

        <!-- Divider -->
        <div class="h-px bg-slate-800 my-2"></div>

        <!-- Laporan -->
        <a href="{{ route('admin.reports.finance') }}"
            class="nav-link flex items-center gap-2.5 px-3 py-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 text-sm font-medium transition-all group">
            <i data-lucide="bar-chart-2" class="w-4 h-4 shrink-0 transition-colors group-hover:text-gym-primary"></i>
            <span class="sidebar-content">Laporan Keuangan</span>
        </a>

    </div>

    <!-- Footer User Info -->
    <div class="p-3 border-t border-slate-800 bg-slate-900/50 shrink-0">
        <div class="flex items-center gap-2.5">
            <img src="https://ui-avatars.com/api/?name=Admin+Gym&background=3b82f6&color=fff"
                class="w-8 h-8 rounded-full border border-slate-700 shrink-0" alt="Avatar">
            <div class="sidebar-content overflow-hidden">
                <p class="text-xs font-semibold text-white truncate">Admin Utama</p>
                <p class="text-[10px] text-slate-500">Superadmin</p>
            </div>
        </div>
    </div>
</aside>

<style>
    /* Smooth collapse animation */
    .menu-group>div {
        max-height: 500px;
        overflow: hidden;
        transition: max-height 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .menu-group>div.collapsed {
        max-height: 0;
    }

    /* Active state dengan border */
    .nav-link.active {
        background: linear-gradient(90deg, rgba(59, 130, 246, 0.15) 0%, rgba(59, 130, 246, 0) 100%);
        color: #60a5fa;
        border-left: 3px solid #3b82f6;
        padding-left: calc(0.75rem - 3px);
    }

    /* Hover improvements */
    .nav-link:not(.active):hover {
        background: rgba(51, 65, 85, 0.5);
    }
</style>

<script>
    // Toggle collapsible menu groups
    function toggleMenuGroup(groupId) {
        const menu = document.getElementById(`menu-${groupId}`);
        const icon = document.getElementById(`icon-${groupId}`);

        menu.classList.toggle('collapsed');
        icon.style.transform = menu.classList.contains('collapsed') ? 'rotate(-90deg)' : 'rotate(0deg)';
    }

    // Initialize: Keep all groups open by default (remove .collapsed class if you want closed by default)
    document.addEventListener('DOMContentLoaded', function () {
        // All groups are open by default, do nothing
        // To start with groups closed, uncomment below:
        // ['management', 'transaction', 'attendance', 'packages'].forEach(id => {
        //     document.getElementById(`menu-${id}`).classList.add('collapsed');
        //     document.getElementById(`icon-${id}`).style.transform = 'rotate(-90deg)';
        // });
    });
</script>