<?php
// PHP Logic remains the same:
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$username = $_SESSION['username'] ?? 'User';
$task_name = $_SESSION['current_task_name'] ?? 'No Task Selected';
?>
<!DOCTYPE html> 
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Pomodoro Timer | <?php echo $task_name; ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    /* ------------------------------------- */
    /* CLEAN & MODERN CSS           */
    /* ------------------------------------- */
    * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
    
    body {
      /* ใช้พื้นหลังสีทึบหรือไล่ระดับง่ายๆ เพื่อให้ Timer เด่น */
      background: linear-gradient(145deg, #1c1f26, #2c3e50); 
      height: 100vh; color: white; text-align: center; 
      display: flex; flex-direction: column;
    }
    
    /* Navbar Styling */
    nav {
      width: 100%; display: flex; justify-content: space-between; align-items: center;
      padding: 18px 60px; background: rgba(0, 0, 0, 0.4); 
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    }
    .logo { font-size: 24px; font-weight: 700; color: #ff6b6b; } /* เน้นสี Pomodoro */
    .nav-links { list-style: none; display: flex; }
    .nav-links li { margin-left: 30px; }
    .nav-links a { text-decoration: none; color: white; opacity: 0.8; transition: opacity 0.3s, color 0.3s; }
    .nav-links a:hover { opacity: 1; color: #ff6b6b; }

    /* Timer Area */
    .timer-container {
      display: flex; flex-direction: column; align-items: center; justify-content: center;
      flex-grow: 1; padding: 20px;
    }
    .task-display {
        margin-bottom: 25px;
        padding: 10px 20px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50px; /* ใช้ขอบโค้งเยอะๆ ดูทันสมัย */
        max-width: 90%;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }
    .task-display h2 {
        font-size: 1.1em;
        font-weight: 500;
        color: #e0e0e0;
    }
    .status-label {
      font-size: 1.5em; margin-bottom: 30px; font-weight: 600;
      color: #ff6b6b; /* เน้นสีสถานะ */
    }
    
    /* Timer Display */
    .timer {
      font-size: 10em; /* ขยายใหญ่ขึ้น */
      font-weight: 700;
      letter-spacing: 5px;
      padding: 20px 40px;
      border-radius: 10px;
      background: rgba(0, 0, 0, 0.3);
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
    }
    
    /* Mode Buttons (Focus/Break) */
    .mode-buttons {
        margin-top: 40px;
        margin-bottom: 20px;
    }
    .mode-buttons button {
      padding: 8px 20px; margin: 0 8px; font-size: 15px; border: none;
      border-radius: 20px; cursor: pointer; transition: background-color 0.3s, color 0.3s;
      background-color: transparent; 
      color: #ccc;
      border: 1px solid #444;
    }
    .mode-buttons button.active {
      background-color: #ff6b6b; /* สีแดง Pomodoro */
      color: white;
      border-color: #ff6b6b;
      font-weight: 600;
    }
    .mode-buttons button:hover:not(.active) {
        background-color: rgba(255, 255, 255, 0.1);
        color: white;
    }
    
    /* Control Buttons (Start/Pause/Reset) */
    .control-buttons button {
      padding: 12px 35px; margin: 10px; font-size: 18px; border: none;
      border-radius: 5px; cursor: pointer; transition: background-color 0.3s, transform 0.1s;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 1px;
    }
    .start { 
      background-color: #4CAF50; /* เขียว */
      color: white; 
    }
    .start:hover { background-color: #43A047; transform: translateY(-1px); }
    
    .pause { 
      background-color: #FFC107; /* เหลือง */
      color: #333; 
    }
    .pause:hover { background-color: #FFB300; transform: translateY(-1px); }

    .reset { 
      background-color: #E91E63; /* ชมพู */
      color: white; 
    }
    .reset:hover { background-color: #C2185B; transform: translateY(-1px); }

    /* --- Hamburger Menu & Navbar --- */
/* ซ่อนลิงก์ Logout เดิมและลิงก์อื่นๆ */
.nav-links { display: none; } 

.navbar {
    width: 100%; display: flex; justify-content: space-between; align-items: center;
    padding: 18px 60px; background: rgba(0, 0, 0, 0.4); 
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
    position: relative; /* สำคัญสำหรับ dropdown */
}
.hamburger-menu {
    position: relative;
    display: inline-block;
}
#hamburger-btn {
    background: none;
    border: none;
    color: white;
    font-size: 2rem;
    cursor: pointer;
    padding: 5px 10px;
}
.dropdown-content {
    display: none;
    position: absolute;
    right: 0;
    top: 55px; /* ปรับให้ลงมาจาก Navbar เล็กน้อย */
    background-color: #333; /* Darker background for menu */
    min-width: 180px;
    box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.4);
    z-index: 1000;
    border-radius: 5px;
    overflow: hidden;
    text-align: left;
}
.dropdown-content a {
    color: white;
    padding: 12px 16px;
    text-decoration: none;
    display: block;
    margin: 0;
    transition: background-color 0.2s;
}
.dropdown-content a:hover {
    background-color: #ff6b6b; /* Pomodoro color on hover */
}
.dropdown-content hr {
    border: 0;
    border-top: 1px solid #555;
    margin: 0;
}
.show {
    display: block;
}

/* --- End Task Button --- */
.end-task-wrapper {
    margin-top: 30px;
}
#endTaskBtn {
    padding: 10px 25px;
    background-color: #e74c3c;
    color: white;
    border: none;
    border-radius: 50px;
    cursor: pointer;
    font-size: 1rem;
    font-weight: 600;
    transition: background-color 0.2s;
}
#endTaskBtn:hover {
    background-color: #c0392b;
}

/* --- Activity and Stats Section --- */
.activity-container {
    width: 80%;
    max-width: 1000px;
    margin: 40px auto;
    padding: 30px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
}
.activity-container h2, .activity-container h3 {
    color: #ff6b6b;
    margin-bottom: 20px;
    border-bottom: 2px solid #555;
    padding-bottom: 10px;
}
.activity-container table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    font-size: 0.9em;
}
.activity-container th, .activity-container td {
    padding: 12px 15px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    text-align: left;
}
.activity-container th {
    background-color: rgba(0, 0, 0, 0.3);
    font-weight: 700;
    color: #eee;
}
.activity-container tr:nth-child(even) {
    background-color: rgba(0, 0, 0, 0.1);
}
.activity-container p {
    text-align: left;
    margin-bottom: 15px;
}

  </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">Pomodoro</div>
        
        <div class="hamburger-menu">
            <button id="hamburger-btn" aria-label="Open menu">
                &#9776; </button>
            <div id="dropdown-menu" class="dropdown-content">
                <a href="index.php">Timer</a>
                <a href="about.html">About Pomodoro</a>
                <a href="profile.php">👤 Profile</a>
                <a href="#activity-section">📝 Activity & Stats</a>
                <hr>
                <a href="logout.php">🚪 Logout (<?php echo $username; ?>)</a>
            </div>
        </div>
    </nav>
    
    <div class="timer-container">
    <div class="task-display">
        <h2>Current Task: **<?php echo $task_name; ?>**</h2>
    </div>
    
    <div class="timer" id="timerDisplay">25:00</div>
    <div id="statusLabel" class="status-label">Focus Mode</div>
    
    <div class="mode-buttons">
      <button id="focusBtn" class="active" onclick="setMode('focus')">Focus (25m)</button>
      <button id="breakBtn" onclick="setMode('break')">Short Break (5m)</button>
      <button id="longBtn" onclick="setMode('long')">Long Break (15m)</button>
    </div>

    <div class="control-buttons">
      <button class="start" onclick="startTimer()">Start</button>
      <button class="pause" onclick="pauseTimer()">Pause</button>
      <button class="reset" onclick="resetTimer()">Reset</button>
    </div>
    
    <?php if (isset($_SESSION['current_activity_id'])): ?>
    <div class="end-task-wrapper">
        <button id="endTaskBtn">End Current Task</button>
    </div>
    <?php endif; ?>
</div>
    
    <a id="activity-section"></a>
    <div class="activity-container">
        <?php 
        require_once 'config.php';
        $user_id = $_SESSION['user_id'];
        
        // 1. แสดงสถิติรวม (Total Time)
        $sql_stats = "SELECT SUM(duration_minutes) AS total_time FROM activities WHERE user_id = ?";
        $stmt_stats = $conn->prepare($sql_stats);
        $stmt_stats->bind_param("i", $user_id);
        $stmt_stats->execute();
        $result_stats = $stmt_stats->get_result();
        $stats = $result_stats->fetch_assoc();
        $total_minutes = $stats['total_time'] ?? 0;
        $total_hours = number_format($total_minutes / 60, 2);

        echo "<h2>📝 My Activity & Stats</h2>";
        echo "<h3>📊 Time Statistics</h3>";
        echo "<p>Total Time Focused: <strong>{$total_hours} Hours</strong> ({$total_minutes} minutes)</p>";
        
        // 2. แสดงรายการกิจกรรมทั้งหมด
        $sql_activities = "SELECT task_name, task_description, start_time, end_time, duration_minutes 
                           FROM activities 
                           WHERE user_id = ? 
                           ORDER BY start_time DESC";
        $stmt_activities = $conn->prepare($sql_activities);
        $stmt_activities->bind_param("i", $user_id);
        $stmt_activities->execute();
        $activities = $stmt_activities->get_result();

        if ($activities->num_rows > 0) {
            echo "<h3>Activity History</h3>";
            echo "<table>";
            echo "<tr><th>Task Name</th><th>Description</th><th>Start Time</th><th>Duration</th><th>Status</th></tr>";
            while($row = $activities->fetch_assoc()) {
                $duration_text = $row['duration_minutes'] ? "{$row['duration_minutes']} min" : "Active";
                $status_color = $row['end_time'] ? "Completed" : "Active";
                
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['task_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['task_description']) . "</td>";
                echo "<td>" . date('Y-m-d H:i', strtotime($row['start_time'])) . "</td>";
                echo "<td>" . $duration_text . "</td>";
                echo "<td>" . $status_color . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No activities recorded yet.</p>";
        }
        ?>
    </div>
    
    <audio id="beepSound" src="assets/sounds/beep.mp3" preload="auto"></audio> 
  
<script>
    // --- 🛑 TIMER CORE LOGIC (ส่วนที่ขาดหายไป) 🛑 ---
    let minutes = 25;
    let seconds = 0;
    let timer;
    let running = false;
    let currentMode = "focus";
    const timerDisplay = document.getElementById("timerDisplay");
    const statusLabel = document.getElementById("statusLabel");
    const beepSound = document.getElementById("beepSound");

    function updateDisplay() {
      timerDisplay.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
    }

    function setMode(mode) {
      if (running) {
          if (!confirm("Timer is running. Are you sure you want to switch modes and reset?")) {
              return;
          }
      }
      
      clearInterval(timer);
      running = false;
      currentMode = mode;
      
      document.querySelectorAll('.mode-buttons button').forEach(btn => btn.classList.remove('active'));

      if (mode === "focus") {
        minutes = 25;
        statusLabel.textContent = "Focus Mode";
        document.getElementById("focusBtn").classList.add('active');
      } else if (mode === "break") {
        minutes = 5;
        statusLabel.textContent = "Short Break";
        document.getElementById("breakBtn").classList.add('active');
      } else {
        minutes = 15;
        statusLabel.textContent = "Long Break";
        document.getElementById("longBtn").classList.add('active');
      }

      seconds = 0;
      updateDisplay();
    }

    function startTimer() {
      if (!running) {
        running = true;
        timer = setInterval(() => {
          if (seconds === 0) {
            if (minutes === 0) {
              clearInterval(timer);
              beepSound.play(); 
              alert(`${statusLabel.textContent} complete!`);
              running = false;
              // ⚠️ ถ้าจบเวลา, คุณอาจต้องการเรียก end_task.php ที่นี่
              resetTimer(); // รีเซ็ตเพื่อเริ่มรอบใหม่
              return;
            }
            minutes--;
            seconds = 59;
          } else {
            seconds--;
          }
          updateDisplay();
        }, 1000);
      }
    }

    function pauseTimer() {
      clearInterval(timer);
      running = false;
    }

    function resetTimer() {
      setMode(currentMode); 
    }
    // --- 🛑 จบส่วน TIMER CORE LOGIC 🛑 ---


    // --- NEW JAVASCRIPT FOR UI & ACTIVITY ---
    // 1. Hamburger Menu Toggle
    document.getElementById('hamburger-btn').addEventListener('click', function() {
        document.getElementById('dropdown-menu').classList.toggle('show');
    });

    window.onclick = function(event) {
        if (!event.target.matches('#hamburger-btn')) {
            var dropdowns = document.getElementsByClassName("dropdown-content");
            for (var i = 0; i < dropdowns.length; i++) {
                var openDropdown = dropdowns[i];
                if (openDropdown.classList.contains('show')) {
                    openDropdown.classList.remove('show');
                }
            }
        }
    }
    
    // 2. End Task Button Action
    <?php if (isset($_SESSION['current_activity_id'])): ?>
    document.getElementById('endTaskBtn').addEventListener('click', function() {
        if (confirm('Are you sure you want to end the current task and stop time tracking?')) {
            // ไปที่ end_task.php เพื่อบันทึกเวลาสิ้นสุดและคำนวณระยะเวลา
            window.location.href = 'end_task.php'; 
        }
    });
    <?php endif; ?>
    
    // ตั้งค่าและแสดงผลนาฬิกาเป็นครั้งแรก
    updateDisplay(); 
</script>
</body>
</html>