<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('sidebarToggle')?.addEventListener('click', function () {
        document.getElementById('sidebarMenu').classList.toggle('show');
    });

    function pilihLab(namaLab) {
        const selectLab = document.getElementById('selectLabModal');
        if (selectLab) {
            selectLab.value = namaLab;
        }
    }
</script>
