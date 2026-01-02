addEventListener("DOMContentLoaded", () => {
    document.getElementById('profilePhoto').addEventListener('change', function() {
        const fileName = this.files[0]?.name || 'Nenhum arquivo selecionado';
        document.getElementById('file-name').textContent = fileName;
    });
});