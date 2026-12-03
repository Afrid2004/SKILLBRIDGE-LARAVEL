<aside id="backendSidebar"
    class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-slate-200 bg-white transition-all duration-300 ease-in-out lg:static lg:z-30 lg:w-64 lg:translate-x-0">

    {{-- Logo --}}
    <div class="flex h-20 shrink-0 items-center justify-between border-b border-slate-100 px-5">

        <a href="{{ route('home.index') }}" class="sidebar-logo-text flex items-center gap-2.5 overflow-hidden">
            <img id="logoFull" src="{{ asset('assets/images/skillbridge.png') }}" alt="SkillBridge"
                class="h-auto w-36 shrink-0 object-contain">
            <img id="logoShort" src="{{ asset('assets/images/logoshort.png') }}" alt="SkillBridge"
                class="hidden h-10 w-10 shrink-0 object-contain">
        </a>

        {{-- Mobile Close --}}
        <button onclick="closeSidebar()" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 lg:hidden"
            aria-label="Close sidebar">
            <i class="bi bi-x-lg text-lg"></i>
        </button>

    </div>

    {{-- Navigation --}}
    <nav class="flex-1 space-y-7 overflow-y-auto px-3 py-6">
        <div>

            {{-- ================= OVERVIEW ================= --}}
            <div>
                <p class="sidebar-label mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.15em] text-slate-400">
                    Overview</p>
                @can('view dashboard')
                    <a href="{{ route('dashboard') }}"
                        class="sidebar-link group flex items-center gap-3 rounded-xl bg-blue-50 px-3 py-3 text-sm font-semibold text-primary transition hover:bg-blue-100"
                        title="Dashboard">
                        <i class="bi bi-grid-1x2-fill h-5 w-5 shrink-0 text-lg"></i>
                        <span class="sidebar-label whitespace-nowrap">Dashboard</span>
                    </a>
                @endcan
            </div>

            {{-- ================= CLIENT MENU ================= --}}
            @role('client')
                <div class="mt-6">
                    <div class="space-y-1">
                        @canany(['view own projects', 'create projects'])
                            <a href="{{ route('dashboard.my-projects.index') }}"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="My Projects">
                                <i class="bi bi-briefcase h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">My Projects</span>
                            </a>
                        @endcanany

                        @can('browse freelancers')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Find Freelancers">
                                <i class="bi bi-people h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">Find Freelancers</span>
                            </a>
                        @endcan

                        @can('manage received proposals')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Received Proposals">
                                <i class="bi bi-file-earmark-text h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">Received Proposals</span>
                            </a>
                        @endcan

                        @can('view own contracts')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="My Hired Freelancers">
                                <i class="bi bi-file-earmark-check h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">My Contracts</span>
                            </a>
                        @endcan

                        @can('view messages')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Messages">
                                <i class="bi bi-chat-dots h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">Messages</span>
                            </a>
                        @endcan
                    </div>
                </div>
            @endrole

            {{-- ================= ADMIN MENU ================= --}}
            @role('admin|super admin')
                <div class="mt-6">
                    <div class="space-y-1">
                        @can('manage users')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100"
                                title="Manage Users">
                                <i class="bi bi-people text-lg"></i>
                                <span class="sidebar-label">Manage Users</span>
                            </a>
                        @endcan

                        @can(['manage all projects', 'approve projects'])
                            <a href="{{ route('admin.pending-projects.index') }}"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100"
                                title="Pending Projects">
                                <i class="bi bi-clock-history text-lg"></i>
                                <span class="sidebar-label">Pending Projects</span>
                            </a>
                            <a href="{{ route('admin.projects.index') }}"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100"
                                title="All Projects">
                                <i class="bi bi-briefcase text-lg"></i>
                                <span class="sidebar-label">All Projects</span>
                            </a>
                        @endcan

                        @can('view proposals')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100"
                                title="Pending Proposals">
                                <i class="bi bi-hourglass-split text-lg"></i>
                                <span class="sidebar-label">Pending Proposals</span>
                            </a>
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100"
                                title="All Proposals">
                                <i class="bi bi-file-earmark-text text-lg"></i>
                                <span class="sidebar-label">All Proposals</span>
                            </a>
                        @endcan

                        @can('manage categories')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100"
                                title="Categories">
                                <i class="bi bi-grid-3x3-gap text-lg"></i>
                                <span class="sidebar-label">Categories</span>
                            </a>
                        @endcan
                    </div>
                </div>
            @endrole


            {{-- ================= FREELANCER MENU ================= --}}
            @role('freelancer')
                <div class="mt-6">
                    <div class="space-y-1">

                        @can('browse projects')
                            <a href="{{ route('tasks.index') }}"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Browse Tasks">
                                <i class="bi bi-briefcase text-lg"></i>
                                <span class="sidebar-label">Browse Tasks</span>
                            </a>
                        @endcan

                        @can('view proposals')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="My Proposals">
                                <i class="bi bi-file-earmark-text text-lg"></i>
                                <span class="sidebar-label">My Proposals</span>
                            </a>
                        @endcan

                        @can('view own contracts')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="My Contracts">
                                <i class="bi bi-file-earmark-check text-lg"></i>
                                <span class="sidebar-label">My Contracts</span>
                            </a>
                        @endcan

                        @can('view own earnings')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="My Earnings">
                                <i class="bi bi-wallet2 text-lg"></i>
                                <span class="sidebar-label">My Earnings</span>
                            </a>
                        @endcan

                        @can('view messages')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Messages">
                                <i class="bi bi-chat-dots text-lg"></i>
                                <span class="sidebar-label">Messages</span>
                            </a>
                        @endcan

                    </div>
                </div>
            @endrole


            {{-- ================= COMMON ACCOUNT ================= --}}
            <div class="mt-6">
                <p class="sidebar-label mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.15em] text-slate-400">
                    Account</p>
                <div class="space-y-1">
                    <a href="{{ route('dashboard.my-profile') }}"
                        class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                        title="My Profile">
                        <i class="bi bi-person-circle h-5 w-5 shrink-0 text-lg"></i>
                        <span class="sidebar-label">My Profile</span>
                    </a>
                </div>
            </div>

            {{-- এখানে শুধু Admin Role থাকা ইউজারই Menu-গুলো দেখতে পাবে। তাহলে @can কখন লাগবে? যেকোনো Role-এর এমন ইউজার Menu-টি দেখতে পাবে, যার manage users Permission আছে। --}}
            {{-- role wise sidebar using spite optional --}}
            {{-- @role('admin')
                <a href="#">User Management</a>
                <a href="#">All Projects</a>
            @endrole --}}
        </div>


    </nav>

    {{-- Sidebar Bottom --}}
    <div class="shrink-0 border-t border-slate-100 p-4">

        <div class="flex items-center gap-3 rounded-xl bg-slate-50 p-3">

            <div
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 font-bold text-primary">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>

            <div class="sidebar-label min-w-0">
                <p class="truncate text-sm font-semibold text-slate-800">
                    {{ Auth::user()->name }}
                </p>
                <p class="text-xs capitalize text-slate-500">
                    {{ Auth::user()->getRoleNames()->first() }}
                </p>
            </div>

        </div>

    </div>

</aside>
