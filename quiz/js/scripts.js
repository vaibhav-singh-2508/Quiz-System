function toggleMenu() {
    var menu = document.getElementById("menu");
    menu.style.display = (menu.style.display === "block") ? "none" : "block";
  }
  
  function loadDashboard() {
    document.getElementById("dashboard").innerHTML = "<h1>Dashboard</h1><p>Welcome to the admin dashboard.</p>";
  }
  
  function loadCreateTest() {
    document.getElementById("dashboard").innerHTML = "<h1>Create Test</h1><p>Create MCQ tests subject and course wise.</p>";
  }
  
  function loadManageStudents() {
    document.getElementById("dashboard").innerHTML = "<h1>Manage Students</h1><p>Manage student details here.</p>";
  }
  
  function loadViewResults() {
    document.getElementById("dashboard").innerHTML = "<h1>View Results</h1><p>View results of students who gave exams.</p>";
  }
  
  function loadFeedback() {
    document.getElementById("dashboard").innerHTML = "<h1>Feedback</h1><p>Provide and view feedback here.</p>";
  }
  
  function logout() {
    // Add logout functionality here
    alert("Logout clicked. Add your logout code.");
  }
  