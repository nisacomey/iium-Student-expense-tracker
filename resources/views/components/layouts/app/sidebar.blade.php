<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')

        <style>
            body {
                background-color: #FAF7F2 !important;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160' viewBox='0 0 160 160'%3E%3Cg opacity='.65'%3E%3Cg transform='translate(35 35)'%3E%3Cellipse cx='0' cy='-9' rx='6' ry='10' fill='%23D9A5A5'/%3E%3Cellipse cx='9' cy='0' rx='6' ry='10' fill='%23D9A5A5' transform='rotate(90 9 0)'/%3E%3Cellipse cx='0' cy='9' rx='6' ry='10' fill='%23D9A5A5'/%3E%3Cellipse cx='-9' cy='0' rx='6' ry='10' fill='%23D9A5A5' transform='rotate(90 -9 0)'/%3E%3Ccircle r='3' fill='%23C69A62'/%3E%3C/g%3E%3Cpath d='M105 90 Q120 70 135 88 Q120 105 105 90' fill='%23647C70'/%3E%3Cpath d='M110 95 Q125 110 143 100 Q128 85 110 95' fill='%23A7B8A9'/%3E%3Cg transform='translate(125 30)'%3E%3Cellipse cx='0' cy='-6' rx='4' ry='7' fill='%23E8BFC0'/%3E%3Cellipse cx='6' cy='0' rx='4' ry='7' fill='%23E8BFC0'/%3E%3Cellipse cx='0' cy='6' rx='4' ry='7' fill='%23E8BFC0'/%3E%3Cellipse cx='-6' cy='0' rx='4' ry='7' fill='%23E8BFC0'/%3E%3Ccircle r='2' fill='%23C69A62'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
                background-repeat: repeat;
                background-attachment: fixed;
            }

            main {
                background: transparent !important;
            }
        </style>
    </head>

    <body class="min-h-screen bg-[#FAF7F2] text-[#594B50]">

        <flux:sidebar sticky stashable class="border-r border-[#DCE5DE] bg-[#647C70] text-white">

            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <!-- App Logo -->
            <a href="{{ route('dashboard') }}" class="mr-5 flex items-center space-x-2" wire:navigate>
                <x-app-logo class="size-8" href="#"></x-app-logo>
            </a>

            <!-- Main Navigation -->
            <flux:navlist variant="outline">

                <flux:navlist.group heading="MAIN MENU" class="grid">

                    <!-- Dashboard -->
                    <flux:navlist.item
                        icon="home"
                        :href="route('dashboard')"
                        :current="request()->routeIs('dashboard')"
                        class="{{ request()->routeIs('dashboard') ? '!text-[#594B50]' : '!text-white' }}"
                        wire:navigate>
                        Dashboard
                    </flux:navlist.item>

                    <!-- Add Expense -->
                    <flux:navlist.item
                        icon="plus-circle"
                        :href="route('expenses.create')"
                        :current="request()->routeIs('expenses.create')"
                        class="{{ request()->routeIs('expenses.create') ? '!text-[#594B50]' : '!text-white' }}"
                        wire:navigate>
                        Add Expense
                    </flux:navlist.item>

                    <!-- My Expenses -->
                    <flux:navlist.item
                        icon="wallet"
                        :href="route('expenses.index')"
                        :current="request()->routeIs('expenses.index', 'expenses.edit')"
                        class="{{ request()->routeIs('expenses.index', 'expenses.edit') ? '!text-[#594B50]' : '!text-white' }}"
                        wire:navigate>
                        My Expenses
                    </flux:navlist.item>

                    <!-- Monthly Budget -->
                    <flux:navlist.item
                        icon="credit-card"
                        :href="route('budget.index')"
                        :current="request()->routeIs('budget.index')"
                        class="{{ request()->routeIs('budget.index') ? '!text-[#594B50]' : '!text-white' }}"
                        wire:navigate>
                        Monthly Budget
                    </flux:navlist.item>

                    <flux:navlist.item :href="route('tips')" :current="request()->routeIs('tips')">
                        Saving Tips
                    </flux:navlist.item>

                </flux:navlist.group>

            </flux:navlist>

            <flux:spacer />

            <!-- Desktop User Profile -->
            <flux:dropdown position="bottom" align="start">

                <button
                    type="button"
                    class="flex w-full items-center gap-3 rounded-lg px-3 py-3 text-left text-white hover:bg-white/10">

                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white font-bold text-[#647C70]">
                        {{ auth()->user()->initials() }}
                    </span>

                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-semibold text-white">
                            {{ auth()->user()->name }}
                        </span>

                        <span class="block truncate text-xs text-white">
                            {{ auth()->user()->email }}
                        </span>
                    </span>

                    <span class="text-white">
                        <flux:icon name="chevrons-up-down" class="size-4" />
                    </span>

                </button>

                <!-- Profile Dropdown Menu -->
                <flux:menu class="w-[220px]">

                    <flux:menu.radio.group>
                        <div class="p-2 text-sm">
                            <div class="font-semibold">
                                {{ auth()->user()->name }}
                            </div>

                            <div class="text-xs text-gray-500">
                                {{ auth()->user()->email }}
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <!-- Settings -->
                    <flux:menu.item href="/settings/profile" icon="cog" wire:navigate>
                        Settings
                    </flux:menu.item>

                    <flux:menu.separator />

                    <!-- Log Out -->
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf

                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full">
                            Log Out
                        </flux:menu.item>
                    </form>

                </flux:menu>

            </flux:dropdown>

        </flux:sidebar>

        <!-- Mobile Header -->
        <flux:header class="lg:hidden">

            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <!-- Mobile User Menu -->
            <flux:dropdown position="top" align="end">

                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>

                    <flux:menu.radio.group>
                        <div class="p-2 text-sm">
                            <div class="font-semibold">
                                {{ auth()->user()->name }}
                            </div>

                            <div class="text-xs text-gray-500">
                                {{ auth()->user()->email }}
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.item href="/settings/profile" icon="cog" wire:navigate>
                        Settings
                    </flux:menu.item>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf

                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full">
                            Log Out
                        </flux:menu.item>
                    </form>

                </flux:menu>

            </flux:dropdown>

        </flux:header>

        {{ $slot }}

        @fluxScripts

    </body>
</html>
