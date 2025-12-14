function toggleTaskStatus(checkbox) {
    const taskId = checkbox.getAttribute('data-task-id');
    const isChecked = checkbox.checked;
    const taskCard = checkbox.closest('.task-card');

    fetch('taskcheck.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `id=${taskId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            if (isChecked) {
                taskCard.classList.add('done');
            } else {
                taskCard.classList.remove('done');
            }
            
        } else {
            checkbox.checked = !isChecked; 
            alert('Failed Update');
        }
    })
    .catch(error => {
        checkbox.checked = !isChecked; 
        alert('Connection Error');
    });
}

document.querySelectorAll(".menu-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        document.querySelectorAll(".menu-btn").forEach(b => {
            if (b !== btn) b.classList.remove("active");
        });

        btn.classList.toggle("active");
    });
});

document.addEventListener("click", (e) => {
    if (!e.target.classList.contains("menu-btn")) {
        document.querySelectorAll(".menu-btn").forEach(b => b.classList.remove("active"));
    }
});