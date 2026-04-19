<script>
async function handleAction(id, action) {
    // 1. Correctly grab the button and card
    const btn = event.currentTarget; 
    const card = btn.closest('.alumni-card');
    
    const verb = action === 'approve' ? 'approve' : 'reject';
    if(!confirm(`Are you sure you want to ${verb} this alumnus?`)) return;

    // Add a loading state to the button so the user doesn't double-click
    btn.disabled = true;
    btn.innerText = "Processing...";

    try {
        // Change the filename below to match your ACTUAL file (approve-user.php or get-approve-user.php)
        const response = await fetch(`api/get-approve-user.php?id=${id}&action=${action}`);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        // 2. READ AS TEXT FIRST (This is the secret fix)
        const rawResponse = await response.text();
        console.log("Server said:", rawResponse);

        // 3. TRY TO PARSE
        let result;
        try {
            result = JSON.parse(rawResponse);
        } catch (parseError) {
            console.error("JSON Parse Fail. Raw content was:", rawResponse);
            alert("The server sent back an invalid format. Check the console (F12) to see the error.");
            btn.disabled = false;
            btn.innerText = verb.charAt(0).toUpperCase() + verb.slice(1);
            return;
        }
        
        if(result.success) {
            // SUCCESS ANIMATION
            card.style.transition = 'all 0.5s cubic-bezier(0.4, 0, 0.2, 1)';
            card.style.opacity = '0';
            card.style.transform = 'translateY(-20px) scale(0.95)';
            
            setTimeout(() => {
                card.remove();
                const remaining = document.querySelectorAll('.alumni-card');
                if(remaining.length === 0) {
                    location.reload(); 
                }
            }, 500);
        } else {
            alert("Database Error: " + result.error);
            btn.disabled = false;
        }
    } catch (e) {
        console.error("Connection error:", e);
        alert("System Error: Could not connect to the server.");
        btn.disabled = false;
    }
}

// Real-time Search Filter (Keep this as is, it's fine)
document.getElementById('alumniSearch').addEventListener('input', function(e) {
    const term = e.target.value.toLowerCase();
    const cards = document.querySelectorAll('.alumni-card');
    
    cards.forEach(card => {
        const content = card.innerText.toLowerCase(); 
        card.style.display = content.includes(term) ? 'block' : 'none';
    });
});
</script>