    <div class="footer">
        &copy; <?= date('Y') ?> Sistem Penjualan
    </div>
</div><!-- end main-wrap -->

<script>
function toggleSidebar() {
    var s = document.getElementById('sidebar');
    var m = document.getElementById('mainWrap');
    if (!s) return;
    if (s.classList.contains('collapsed')) {
        s.classList.remove('collapsed');
        if (m) m.style.marginLeft = '210px';
    } else {
        s.classList.add('collapsed');
        if (m) m.style.marginLeft = '0';
    }
}
setTimeout(function(){
    document.querySelectorAll('.alert-auto').forEach(function(el){ el.style.display='none'; });
}, 4000);
document.addEventListener('click', function(e){
    if (e.target.classList.contains('confirm-del')) {
        var n = e.target.getAttribute('data-nama') || 'data ini';
        if (!confirm('Hapus ' + n + '?\nData tidak bisa dikembalikan!')) e.preventDefault();
    }
});
</script>
</body>
</html>
