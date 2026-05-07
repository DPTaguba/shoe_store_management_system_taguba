<nav x-data="{ open: false }" class="border-b border-stone-200/80 bg-white/85 backdrop-blur">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-6">
            <a href="<?php echo e(route('dashboard')); ?>" class="flex items-center gap-3">
                <span class="rounded-2xl bg-stone-900 px-3 py-2 text-sm font-black uppercase tracking-[0.3em] text-amber-300">SS</span>
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.22em] text-stone-500">Shoe Store</p>
                    <p class="text-lg font-bold text-stone-900">Management System</p>
                </div>
            </a>

            <div class="hidden items-center gap-2 md:flex">
                <?php
                    $links = [
                        ['label' => 'Dashboard', 'route' => 'dashboard'],
                        ['label' => 'Products', 'route' => 'shoe-products.index'],
                        ['label' => 'Orders', 'route' => 'orders.index'],
                        ['label' => 'Payments', 'route' => 'payments.index'],
                    ];
                ?>

                <?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a
                        href="<?php echo e(route($link['route'])); ?>"
                        class="<?php echo e(request()->routeIs($link['route']) || request()->routeIs(str_replace('.index', '.*', $link['route'])) ? 'bg-stone-900 text-white' : 'text-stone-600 hover:bg-stone-100 hover:text-stone-900'); ?> rounded-full px-4 py-2 text-sm font-semibold transition"
                    >
                        <?php echo e($link['label']); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div class="hidden items-center gap-3 md:flex">
            <a href="<?php echo e(route('profile.edit')); ?>" class="btn-secondary">Profile</a>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn-primary">Log Out</button>
            </form>
        </div>

        <button @click="open = ! open" class="rounded-2xl border border-stone-300 p-2 text-stone-700 md:hidden">
            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div x-show="open" x-transition class="border-t border-stone-200 bg-white px-4 py-4 md:hidden">
        <div class="space-y-2">
            <a href="<?php echo e(route('dashboard')); ?>" class="block rounded-2xl px-4 py-3 text-sm font-semibold <?php echo e(request()->routeIs('dashboard') ? 'bg-stone-900 text-white' : 'bg-stone-100 text-stone-700'); ?>">Dashboard</a>
            <a href="<?php echo e(route('shoe-products.index')); ?>" class="block rounded-2xl px-4 py-3 text-sm font-semibold <?php echo e(request()->routeIs('shoe-products.*') ? 'bg-stone-900 text-white' : 'bg-stone-100 text-stone-700'); ?>">Products</a>
            <a href="<?php echo e(route('orders.index')); ?>" class="block rounded-2xl px-4 py-3 text-sm font-semibold <?php echo e(request()->routeIs('orders.*') ? 'bg-stone-900 text-white' : 'bg-stone-100 text-stone-700'); ?>">Orders</a>
            <a href="<?php echo e(route('payments.index')); ?>" class="block rounded-2xl px-4 py-3 text-sm font-semibold <?php echo e(request()->routeIs('payments.*') ? 'bg-stone-900 text-white' : 'bg-stone-100 text-stone-700'); ?>">Payments</a>
            <a href="<?php echo e(route('profile.edit')); ?>" class="block rounded-2xl bg-stone-100 px-4 py-3 text-sm font-semibold text-stone-700">Profile</a>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="w-full rounded-2xl bg-stone-900 px-4 py-3 text-sm font-semibold text-white">Log Out</button>
            </form>
        </div>
    </div>
</nav>
<?php /**PATH C:\Users\SUPERUSER\Desktop\laravel\shoe_store_management_system_Taguba\resources\views/layouts/navigation.blade.php ENDPATH**/ ?>