// Professor_Dashboard.php

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth' });
                }
            });
        });

    
        document.getElementById('explorerBtn').addEventListener('click', function() {
            alert('Redirecting to courses...');
            
        });

        // Add active class to nav links on scroll
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.style.boxShadow = '0 8px 12px rgba(0, 0, 0, 0.15)';
            } else {
                header.style.boxShadow = '0 4px 6px rgba(0, 0, 0, 0.1)';
            }
        });

        // Navbar link animations
        const navLinks = document.querySelectorAll('nav a');
        navLinks.forEach(link => {
            link.addEventListener('mouseover', function() {
                this.style.transform = 'scale(1.05)';
            });
            link.addEventListener('mouseout', function() {
                this.style.transform = 'scale(1)';
            });
        });

        // Initialize on page load
        window.addEventListener('load', function() {
            console.log('Dashboard loaded successfully!');
            document.body.style.opacity = '1';
        });


        // my_courses.html
        // Tab switching functionality
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Remove active class from all tabs
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                // Add active class to clicked tab
                this.classList.add('active');
                
                const tabName = this.dataset.tab;
                console.log('Switched to:', tabName);
                
                // You can add content switching logic here
            });
        });

        // Logout button
        document.getElementById('logoutBtn').addEventListener('click', function() {
            if(confirm('Are you sure you want to logout?')) {
                console.log('Logging out...');
                window.location.href = 'login.php';
            }
        });

        // Course row interactions
        document.querySelectorAll('#coursesTable tbody tr').forEach(row => {
            row.addEventListener('click', function() {
                this.style.backgroundColor = '#f0f9ff';
                setTimeout(() => {
                    this.style.backgroundColor = '';
                }, 300);
            });
        });

        // Add hover animation to links
        document.querySelectorAll('table a').forEach(link => {
            link.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.05)';
                this.style.display = 'inline-block';
            });
            link.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        });



        // questions_tasks.html
        // Tab switching functionality
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                const tabName = this.dataset.tab;
                console.log('Switched to:', tabName);
            });
        });

        // Logout button
        document.getElementById('logoutBtn').addEventListener('click', function() {
            if(confirm('Are you sure you want to logout?')) {
                console.log('Logging out...');
                window.location.href = 'login.php';
            }
        });

        // Add Question Form
        document.getElementById('addQuestionForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const course = document.getElementById('courseSelect').value;
            const question = document.getElementById('questionText').value;
            
            if(!course || !question) {
                alert('Please fill in all fields');
                return;
            }

            // Create new row
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td>${course}</td>
                <td>
                    <div class="question-text">
                        <span class="question-icon">📄</span>
                        <span>${question}</span>
                    </div>
                </td>
                <td><a href="#">0 submitted</a></td>
            `;

            // Add to table
            document.getElementById('questionsTable').querySelector('tbody').appendChild(newRow);

            // Reset form
            this.reset();

            // Show success message
            alert('Question added successfully!');

            // Add hover effect to new row
            newRow.addEventListener('mouseenter', function() {
                this.style.backgroundColor = '#f9f9f9';
            });
            newRow.addEventListener('mouseleave', function() {
                this.style.backgroundColor = '';
            });
        });

        // Table row interactions
        document.querySelectorAll('#questionsTable tbody tr').forEach(row => {
            row.addEventListener('click', function() {
                this.style.backgroundColor = '#f0f9ff';
                setTimeout(() => {
                    this.style.backgroundColor = '';
                }, 300);
            });
        });

        // Form validation on input
        document.getElementById('courseSelect').addEventListener('change', function() {
            if(this.value) {
                this.style.borderColor = '#00b365';
            }
        });

        document.getElementById('questionText').addEventListener('input', function() {
            if(this.value.trim().length > 0) {
                this.style.borderColor = '#00b365';
            }
        });