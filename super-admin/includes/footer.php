    </main>
    <footer class="border-t border-white/[0.07] py-6 bg-[#090A0F] text-center text-xs text-zinc-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div>
                <span class="font-bold text-zinc-400">RMS SaaS Platform</span> &copy; <?= date('Y') ?>. Multi-Tenant Architecture.
            </div>
            <div class="flex items-center space-x-4 text-zinc-400 font-medium">
                <span class="inline-flex items-center gap-1.5">System Status: <span class="inline-flex items-center gap-1 font-semibold text-emerald-400"><span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Operational</span></span>
                <span class="inline-flex items-center gap-1.5">Tenant Isolation: <span class="inline-flex items-center gap-1 font-semibold text-amber-400"><?php echo Icon::svg('shield', 'w-3.5 h-3.5'); ?> Active</span></span>
            </div>
        </div>
    </footer>
</body>
</html>
