/*

document.getElementById("loginBtn").addEventListener("click", function() {
    alert("Welcome back!");
  });
  */
 // Simple JS interaction (alert before form submit)
    document.getElementById("loginForm").addEventListener("submit", function(e) {
      const username = document.getElementById("username").value.trim();
      if (username) {
        alert("Welcome back, " + username + "!");
      } else {
        alert("Please enter your username.");
        e.preventDefault(); // stop form submission if empty
      }
    });

