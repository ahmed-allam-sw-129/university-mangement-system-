document.addEventListener('DOMContentLoaded', function(){
    const searchInput = document.getElementById('searchInput');
    const table = document.getElementById('tbl');
    const rows = table.getElementsByTagName('tr');
    searchInput.addEventListener('keyup', function() {
        const filter = searchInput.value.toLowerCase(); 
        for (let i = 1; i < rows.length; i++) {   
            const cells = rows[i].getElementsByTagName('td');     
            const departmentCell = cells[2]; 
            if (departmentCell) {
                const departmentText = departmentCell.textContent 
                if (departmentText.toLowerCase().indexOf(filter) > -1) {
                    rows[i].style.display = "";   
                } else {
                    rows[i].style.display = "none"; 
                }
            }
        }
    });
});