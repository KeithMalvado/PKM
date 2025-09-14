@if(config('app.debug'))
<script>
function checkStorage() {
    fetch('{{ route("admin.verifications.check-storage") }}')
        .then(response => response.json())
        .then(data => {
            console.log('Storage Info:', data);
            alert(JSON.stringify(data, null, 2));
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error checking storage: ' + error.message);
        });
}

function fixStorage() {
    if (!confirm('This will recreate the storage symlink. Continue?')) {
        return;
    }
    
    fetch('{{ route("admin.verifications.fix-storage") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        console.log('Fix Storage Result:', data);
        alert(data.success ? 'Storage fixed successfully!' : 'Failed to fix storage: ' + data.message);
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Error fixing storage: ' + error.message);
    });
}
</script>
@endif
