<?php
// ====== BACKEND SECTION ======

// Database connection
$host = "localhost";
$user = "root";   // change if needed
$pass = "";       // your MySQL password
$db   = "netchat";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle AJAX requests
if (isset($_GET['action'])) {
    header("Content-Type: application/json");

    if ($_GET['action'] === 'getUser') {
        $userId = 1; // Example: logged-in user ID
        $sql = "SELECT username, avatar FROM users WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        echo json_encode($row ?: ["username" => "Guest", "avatar" => "https://via.placeholder.com/50"]);
        exit;
    }

    if ($_GET['action'] === 'getPosts') {
        $sql = "SELECT p.id, p.content, p.image, u.username, u.avatar 
                FROM posts p 
                JOIN users u ON p.user_id = u.id 
                ORDER BY p.created_at DESC";
        $result = $conn->query($sql);
        $posts = [];
        while ($row = $result->fetch_assoc()) {
            $posts[] = $row;
        }
        echo json_encode($posts);
        exit;
    }

    if ($_GET['action'] === 'search') {
        $query = $_GET['q'] ?? '';
        $sql = "SELECT username, avatar FROM users WHERE username LIKE ?";
        $stmt = $conn->prepare($sql);
        $searchTerm = "%" . $query . "%";
        $stmt->bind_param("s", $searchTerm);
        $stmt->execute();
        $result = $stmt->get_result();
        $users = [];
        while ($row = $result->fetch_assoc()) {
            $users[] = $row;
        }
        echo json_encode($users);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Net Chat Home</title>
<style>
/* (Keep your CSS exactly as you wrote it) */
</style>
</head>
<body>

<header>
  <h1>Net Chat</h1>
  <div class="nav-icons">
    <div class="search-container">
      <input type="text" id="searchInput" placeholder="Search...">
      <button class="nav-btn"><img src="https://img.icons8.com/material-outlined/24/000000/search--v1.png"></button>
    </div>
  </div>

  <div id="hamburgerMenu">
    <a href="#" onclick="goToYourActivity()">Your Activity</a>
    <a href="#" onclick="goToReportProblem()">Report a Problem</a>
    <a href="#" onclick="switchAccount()">Switch Account</a>
    <a href="#" onclick="logOut()">Log Out</a>
  </div>
</header>

<div class="container">
  <div class="left-sidebar">
    <div id="userProfile">
      <img id="userAvatar" src="" alt="Profile Picture">
      <div id="userName"></div>
    </div>

    <div id="friendsSection" style="display:flex; align-items:center; gap:10px;">
      <img id="friendAvatar" src="https://via.placeholder.com/40" alt="Friend Pic" style="width:40px; height:40px; border-radius:50%; object-fit:cover;">
      <span>Friends</span>
    </div>

    <div>Shortcuts</div>
  </div>

  <div class="feed" id="feed">
    <div class="stories">
      <div class="story"><img src=""><p>User1</p></div>
      <div class="story"><img src=""><p>User2</p></div>
      <div class="story"><p>User3</p></div>
      <div class="story"><p>User4</p></div>
    </div>
    <div id="searchResultContainer"></div>
  </div>

  <div class="right-sidebar">
    <div>Suggestions</div>
    <div>Contacts</div>
  </div>
</div>

<footer>
  <button class="footer-btn" onclick="stayHome()"><img src="https://img.icons8.com/material-outlined/24/000000/home--v2.png"></button>
  <button class="footer-btn" onclick="goToNotifications()"><img src="https://img.icons8.com/material-outlined/24/000000/appointment-reminders--v1.png"></button>
  <button class="footer-btn" onclick="goToMessages()"><img src="https://img.icons8.com/material-outlined/24/000000/sms.png"></button>
  <button class="footer-btn" onclick="goToFriends()"><img src="https://img.icons8.com/material-outlined/24/000000/group.png"></button>
  <button class="footer-btn" onclick="goToSettings()"><img src="https://img.icons8.com/material-outlined/24/000000/settings.png"></button>
  <button class="footer-btn" onclick="goToMenu()"><img src="https://img.icons8.com/material-outlined/24/000000/menu.png"></button>
</footer>

<script>
// Navigation functions
function stayHome(){ }
function goToMessages(){ window.location.href="Untitled-6.html"; }
function goToSettings(){ window.location.href="Untitled-7.html"; }
function goToFriends(){ window.location.href="Untitled-8.html"; }
function goToNotifications(){ window.location.href="Untitled-9.html"; }
function goToMenu(){
  const menu = document.getElementById('hamburgerMenu');
  menu.style.display = (menu.style.display === "block") ? "none" : "block";
}
function goToYourActivity(){ window.location.href="Untitled-17.html"; }
function goToReportProblem(){ window.location.href="Untitled-22.html"; }
function switchAccount(){ window.location.href='Untitled-15.html'; }
function logOut(){ window.location.href='Untitled-13.html'; }

// Load user profile
fetch('?action=getUser')
  .then(res => res.json())
  .then(data => {
    document.getElementById('userName').textContent = data.username;
    document.getElementById('userAvatar').src = data.avatar;
    document.getElementById('friendAvatar').src = data.avatar;
  });

// Load posts
fetch('?action=getPosts')
  .then(res => res.json())
  .then(posts => {
    const feed = document.getElementById('feed');
    posts.forEach(post => {
      const div = document.createElement('div');
      div.className = 'post';
      div.innerHTML = `
        <div class="post-header">
          <img src="${post.avatar}" class="avatar">
          <div class="username">${post.username}</div>
        </div>
        <div class="post-image">
          <img src="${post.image}" style="width:100%; height:350px; object-fit:cover;">
        </div>
        <div class="post-actions">
          <img src="https://img.icons8.com/material-outlined/24/000000/like--v1.png">
          <img src="https://img.icons8.com/material-outlined/24/000000/comments.png">
          <img src="https://img.icons8.com/material-outlined/24/000000/forward-arrow.png">
        </div>
      `;
      feed.appendChild(div);
    });
  });

// Live search
document.getElementById('searchInput').addEventListener('input', function(){
  const query = this.value.trim();
  if(query !== ""){
    fetch('?action=search&q=' + encodeURIComponent(query))
      .then(res => res.json())
      .then(users => {
        const container = document.getElementById('searchResultContainer');
        container.innerHTML = "";
        users.forEach(user => {
          container.innerHTML += `
            <div style="display:flex; align-items:center; gap:10px;">
              <img src="${user.avatar}" style="width:50px; height:50px; border-radius:50%; object-fit:cover;">
              <div><strong>${user.username}</strong></div>
            </div>
          `;
        });
      });
  } else {
    document.getElementById('searchResultContainer').innerHTML = "";
  }
});
</script>

</body>
</html>
