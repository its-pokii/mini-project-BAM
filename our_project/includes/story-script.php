<script>
async function handleStoryAction(id, action, event) {
    if(!confirm(`Are you sure you want to ${action} this story?`)) return;

    const btn = event.currentTarget;
    const row = btn.closest('.story-row');

    try {
        // We can reuse a similar API structure as the alumni approval
        const response = await fetch(`api/approve-story.php?id=${id}&action=${action}`);
        const result = await response.json();

        if(result.success) {
            row.style.transition = 'all 0.4s ease';
            row.style.opacity = '0';
            row.style.transform = 'translateX(20px)';
            setTimeout(() => row.remove(), 400);
        } else {
            alert("Error: " + result.error);
        }
    } catch (e) {
        console.error("Request failed", e);
    }
}

// Search Filter
document.getElementById('storySearch').addEventListener('input', function(e) {
    const term = e.target.value.toLowerCase();
    const rows = document.querySelectorAll('.story-row');
    rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(term) ? '' : 'none';
    });
});
</script>