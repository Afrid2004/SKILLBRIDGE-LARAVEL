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
                    <p class="sidebar-label mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.15em] text-slate-400">Hire
                        Freelancers</p>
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

                        @can('save freelancers')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Saved Freelancers">
                                <i class="bi bi-bookmark h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">Saved Freelancers</span>
                            </a>
                        @endcan

                        @can('manage received proposals')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Proposals Received">
                                <i class="bi bi-file-earmark-text h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">Proposals Received</span>
                            </a>
                        @endcan
                    </div>
                </div>

                <div class="mt-6">
                    <p class="sidebar-label mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.15em] text-slate-400">Work
                        Management</p>
                    <div class="space-y-1">
                        @can('view own contracts')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="My Contracts">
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

                <div class="mt-6">
                    <p class="sidebar-label mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.15em] text-slate-400">
                        Payments & Feedback</p>
                    <div class="space-y-1">
                        @can('view own payments')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Payments">
                                <i class="bi bi-credit-card h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">Payments</span>
                            </a>
                        @endcan
                        @can('view reviews')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Reviews & Ratings">
                                <i class="bi bi-star h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">Reviews & Ratings</span>
                            </a>
                        @endcan
                    </div>
                </div>
            @endrole

            {{-- ================= FREELANCER MENU ================= --}}
            @role('freelancer')
                <div class="mt-6">
                    <p class="sidebar-label mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.15em] text-slate-400">Find
                        Work</p>
                    <div class="space-y-1">
                        @can('browse projects')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Find Projects">
                                <i class="bi bi-search h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">Find Projects</span>
                            </a>
                        @endcan
                        @can('submit proposals')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="My Proposals">
                                <i class="bi bi-file-earmark-text h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">My Proposals</span>
                            </a>
                        @endcan
                        @can('manage own services')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="My Services">
                                <i class="bi bi-box-seam h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">My Services</span>
                            </a>
                        @endcan
                    </div>
                </div>

                <div class="mt-6">
                    <p class="sidebar-label mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.15em] text-slate-400">Work
                        Management</p>
                    <div class="space-y-1">
                        @can('view own contracts')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="My Contracts">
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

                <div class="mt-6">
                    <p class="sidebar-label mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.15em] text-slate-400">
                        Finance</p>
                    <div class="space-y-1">
                        @can('view own earnings')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="My Earnings">
                                <i class="bi bi-wallet2 h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">My Earnings</span>
                            </a>
                        @endcan
                    </div>
                </div>
            @endrole

            {{-- ================= ADMIN & SUPER ADMIN MENU ================= --}}
            @hasanyrole('admin|super admin')
                <div class="mt-6">
                    <p class="sidebar-label mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.15em] text-slate-400">
                        User Management</p>
                    <div class="space-y-1">
                        @canany(['view users', 'manage users', 'manage admins'])
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Users">
                                <i class="bi bi-people h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">Users</span>
                            </a>
                        @endcanany
                        @canany(['view roles', 'manage roles', 'view permissions', 'manage permissions'])
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Roles & Permissions">
                                <i class="bi bi-shield-lock h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">Roles & Permissions</span>
                            </a>
                        @endcanany
                    </div>
                </div>

                <div class="mt-6">
                    <p class="sidebar-label mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.15em] text-slate-400">
                        Platform Management</p>
                    <div class="space-y-1">
                        @canany(['view categories', 'manage categories'])
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Categories">
                                <i class="bi bi-grid h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">Categories</span>
                            </a>
                        @endcanany
                        @canany(['view skills', 'manage skills'])
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Skills">
                                <i class="bi bi-lightning h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">Skills</span>
                            </a>
                        @endcanany
                        @canany(['view projects', 'manage all projects', 'approve projects'])
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Projects">
                                <i class="bi bi-briefcase h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">Projects</span>
                            </a>
                        @endcanany
                        @can('view proposals')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Proposals">
                                <i class="bi bi-file-earmark-text h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">Proposals</span>
                            </a>
                        @endcan
                        @canany(['view all contracts', 'manage all contracts'])
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Contracts">
                                <i class="bi bi-file-earmark-check h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">Contracts</span>
                            </a>
                        @endcanany
                        @canany(['view services', 'manage all services'])
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Services">
                                <i class="bi bi-box-seam h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">Services</span>
                            </a>
                        @endcanany
                        @can('manage messages')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Messages">
                                <i class="bi bi-chat-dots h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">Messages</span>
                            </a>
                        @endcan
                    </div>
                </div>

                <div class="mt-6">
                    <p class="sidebar-label mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.15em] text-slate-400">
                        Finance & Reports</p>
                    <div class="space-y-1">
                        @can('view transactions')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Transactions">
                                <i class="bi bi-receipt h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">Transactions</span>
                            </a>
                        @endcan
                        @can('manage withdrawals')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Withdrawal Requests">
                                <i class="bi bi-bank h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">Withdrawal Requests</span>
                            </a>
                        @endcan
                        @can('view reviews')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Reviews">
                                <i class="bi bi-star h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">Reviews</span>
                            </a>
                        @endcan
                        @can('view reports')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="Reports">
                                <i class="bi bi-bar-chart h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">Reports</span>
                            </a>
                        @endcan
                        @can('manage settings')
                            <a href="#"
                                class="sidebar-link flex items-center gap-3 rounded-xl px-3 py-3 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-primary"
                                title="System Settings">
                                <i class="bi bi-gear h-5 w-5 shrink-0 text-lg"></i>
                                <span class="sidebar-label">System Settings</span>
                            </a>
                        @endcan
                    </div>
                </div>
            @endhasanyrole

            {{-- ================= COMMON ACCOUNT ================= --}}
            <div class="mt-6">
                <p class="sidebar-label mb-3 px-3 text-[10px] font-bold uppercase tracking-[0.15em] text-slate-400">
                    Account</p>
                <div class="space-y-1">
                    <a href="#"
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
