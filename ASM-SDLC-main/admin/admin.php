<?php
session_start();
include '../connect.php';

// Handle Add or Update User
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_user'])) {
    $id = $_POST['user_id'] ?? '';
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);

    if ($id) {
        // Update (without changing password)
        $sql = "UPDATE Users SET FullName=?, Email=?, PhoneNumber=?, Address=? WHERE UserID=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssi", $fullname, $email, $phone, $address, $id);
    } else {
        // Add new (with password)
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $sql = "INSERT INTO Users (FullName, Email, PasswordHash, PhoneNumber, Address) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssss", $fullname, $email, $password, $phone, $address);
    }

    if (mysqli_stmt_execute($stmt)) {
        header("Location: user.php");
        exit();
    } else {
        echo "Error: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}

// Handle Delete User
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM Users WHERE UserID=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: user.php");
    exit();
}

// Handle Add or Update Doctor
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_doctor'])) {
    $id = $_POST['id'] ?? '';
    $name = trim($_POST['name']);
    $specialty = trim($_POST['specialty']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $available_days = trim($_POST['available_days']);
    $available_times = trim($_POST['available_times']);
    $note = trim($_POST['note']);

    if ($id) {
        // UPDATE
        $sql = "UPDATE doctors SET name=?, specialty=?, phone=?, email=?, available_days=?, available_times=?, note=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssssssi", $name, $specialty, $phone, $email, $available_days, $available_times, $note, $id);
    } else {
        // INSERT
        $sql = "INSERT INTO doctors (name, specialty, phone, email, available_days, available_times, note) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssssss", $name, $specialty, $phone, $email, $available_days, $available_times, $note);
    }

    if (mysqli_stmt_execute($stmt)) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Error: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}

// Handle Delete Doctor
if (isset($_GET['delete_doctor'])) {
    $id = $_GET['delete_doctor'];
    $sql = "DELETE FROM doctor WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: admin.php");
    exit();
}

// Handle Add or Update Payment
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_payment'])) {
    $id = $_POST['payment_id'] ?? '';
    $appointment_id = $_POST['appointment_id'];
    $order_id = trim($_POST['order_id']);
    $amount = trim($_POST['amount']);
    $status = trim($_POST['status']);
    $created_at = date("Y-m-d H:i:s");

    if ($id) {
        $sql = "UPDATE payments SET appointment_id=?, order_id=?, amount=?, status=?, created_at=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "issssi", $appointment_id, $order_id, $amount, $status, $created_at, $id);
    } else {
        $sql = "INSERT INTO payments (appointment_id, order_id, amount, status, created_at) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "issss", $appointment_id, $order_id, $amount, $status, $created_at);
    }

    if (mysqli_stmt_execute($stmt)) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Error: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}

// Handle Delete Payment
if (isset($_GET['delete_payment'])) {
    $id = $_GET['delete_payment'];
    $sql = "DELETE FROM payments WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: admin.php");
    exit();
}

// Handle Add or Update Appointment
if (isset($_POST['save_appointment'])) {
    $id = $_POST['appointment_id'] ?? '';
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $doctor = trim($_POST['doctor']);
    $date = trim($_POST['date']);
    $time = trim($_POST['time']);
    $note = trim($_POST['note_appointment']);

    if ($id) {
        $sql = "UPDATE appointments SET fullname=?, email=?, phone=?, doctor=?, date=?, time=?, note=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssssssi", $fullname, $email, $phone, $doctor, $date, $time, $note, $id);
    } else {
        $sql = "INSERT INTO appointments (fullname, email, phone, doctor, date, time, note) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssssss", $fullname, $email, $phone, $doctor, $date, $time, $note);
    }

    if (mysqli_stmt_execute($stmt)) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Error: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
}

// Handle Delete Appointment
if (isset($_GET['delete_appointment'])) {
    $id = $_GET['delete_appointment'];
    $sql = "DELETE FROM appointments WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header("Location: admin.php");
    exit();
}

// Fetch lists
$result = mysqli_query($conn, "SELECT UserID, FullName, Email, PhoneNumber, Address FROM Users");
$doctors = mysqli_query($conn, "SELECT id, name, specialty, phone, email, available_days, available_times, note FROM doctors");
$payments = mysqli_query($conn, "SELECT id, appointment_id, order_id, amount, status, created_at FROM payments");
$appointments = mysqli_query($conn, "SELECT id, fullname, phone, email, doctor, date, time, note FROM appointments");
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Page</title>
  <link rel="stylesheet" href="admin.css">
  <script src="admin.js"></script>
</head>
<body>
<div class="container">
  <h1 style="text-align:center;color:#f37021">ADMIN PAGE</h1>
  <div class="btn-group" style="text-align:center;margin-bottom:20px">
    <button onclick="showSection('section-user')" class="btn">Manage Users</button>
    <button onclick="showSection('section-doctor')" class="btn">Manage Doctors</button>
    <button onclick="showSection('section-payment')" class="btn">Manage Payments</button>
    <button onclick="showSection('section-appointment')" class="btn">Manage Appointments</button>
  </div>

  <!-- User Management -->
  <div id="section-user" class="form-section" style="display:none;">
    <form method="POST">
      <input type="hidden" name="user_id" id="user_id">
      <input type="text" name="fullname" id="fullname" placeholder="Full Name" required>
      <input type="email" name="email" id="email" placeholder="Email" required>
      <input type="text" name="phone" id="phone" placeholder="Phone Number">
      <input type="text" name="address" id="address" placeholder="Address">
      <input type="password" name="password" id="password" placeholder="Password" required>
      <button type="submit" name="save_user" class="btn">Save</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone Number</th>
            <th>Address</th>
            <th>Action</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $row['UserID'] ?></td>
                <td><?= htmlspecialchars($row['FullName']) ?></td>
                <td><?= htmlspecialchars($row['Email']) ?></td>
                <td><?= htmlspecialchars($row['PhoneNumber']) ?></td>
                <td><?= htmlspecialchars($row['Address']) ?></td>
                <td>
                  
                <button class="btn edit-btn" onclick="editUser(
                '<?= $row['UserID'] ?>',
                '<?= htmlspecialchars($row['FullName']) ?>',
                '<?= htmlspecialchars($row['Email']) ?>',
                '<?= htmlspecialchars($row['PhoneNumber']) ?>',
                '<?= htmlspecialchars($row['Address']) ?>'
            )">Edit</button>
                    <a href="?delete=<?= $row['UserID'] ?>" class="btn delete-btn" onclick="return confirm('Are you sure you want to delete?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>

    <a href="dashboard.php" class="btn back-btn">Back</a>
  </div>

  <!-- Doctor Management -->
  <div id="section-doctor" class="form-section" style="display:none;">
    <form method="POST">
        <input type="hidden" name="id" id="doctor_id">
        <input type="text" name="name" id="doctor_name" placeholder="Doctor Name" required>
        <input type="text" name="specialty" id="doctor_specialty" placeholder="Specialty" required>
        <input type="text" name="phone" id="doctor_phone" placeholder="Phone Number" required>
        <input type="email" name="email" id="doctor_email" placeholder="Email" required>
        <input type="text" name="available_days" id="doctor_available_days" placeholder="Available Days" required>
        <input type="text" name="available_times" id="doctor_available_times" placeholder="Available Times" required>
        <input type="text" name="note" id="doctor_note" placeholder="Note">
        <button type="submit" name="save_doctor" class="btn">Save</button>
    </form>
    <table>
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Specialty</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Days</th>
        <th>Times</th>
        <th>Note</th>
        <th>Action</th>
    </tr>
      <?php while ($row = mysqli_fetch_assoc($doctors)): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name'])?></td>
        <td><?= htmlspecialchars($row['specialty'])?></td>
        <td><?= htmlspecialchars($row['phone'])?></td>
        <td><?= htmlspecialchars($row['email'])?></td>
        <td><?= htmlspecialchars($row['available_days'])?></td>
        <td><?= htmlspecialchars($row['available_times'])?></td>
        <td><?= htmlspecialchars($row['note'])?></td>
        <td>
        <button class="btn edit-btn" onclick="editDoctor(
        '<?= $row['id'] ?>', 
        '<?= htmlspecialchars($row['name']) ?>', 
        '<?= htmlspecialchars($row['specialty']) ?>', 
        '<?= htmlspecialchars($row['phone']) ?>', 
        '<?= htmlspecialchars($row['email']) ?>', 
        '<?= htmlspecialchars($row['available_days']) ?>', 
        '<?= htmlspecialchars($row['available_times']) ?>', 
        '<?= htmlspecialchars($row['note']) ?>'
        )">Edit</button>
          <a href="?delete_doctor=<?= $row['id'] ?>" class="btn delete-btn" onclick="return confirm('Delete this doctor?')">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
    </div>

    <!-- Payment Management -->
    <div id="section-payment" class="form-section" style="display:none">
    <form method="POST">
        <input type="hidden" name="payment_id" id="payment_id">
        <input type="text" name="appointment_id" id="payment_appointment_id" placeholder="Appointment ID" required>
        <input type="text" name="order_id" id="payment_order_id" placeholder="Order ID" required>
        <input type="text" name="amount" id="payment_amount" placeholder="Amount" required>
        <select name="status" id="payment_status">
          <option value="In Progress" selected>In Progress</option>
          <option value="Pending">Pending</option>
          <option value="Paid">Paid</option>
        </select>
        <button type="submit" name="save_payment" class="btn">Save</button>
    </form>
    <table>
      <tr>
        <th>ID</th>
        <th>Appointment ID</th>
        <th>Order ID</th>
        <th>Amount</th>
        <th>Status</th>
        <th>Created At</th>
        <th>Action</th>
      </tr>
      <?php while ($row = mysqli_fetch_assoc($payments)): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['appointment_id']) ?></td>
        <td><?= htmlspecialchars($row['order_id']) ?></td>
        <td><?= htmlspecialchars($row['amount']) ?></td>
        <td><?= htmlspecialchars($row['status']) ?></td>
        <td><?= htmlspecialchars($row['created_at']) ?></td>
        <td>
          <button type="button" class="btn" onclick="editPayment(
          '<?= $row['id'] ?>',
          '<?= htmlspecialchars($row['appointment_id']) ?>',
          '<?= htmlspecialchars($row['order_id']) ?>',
          '<?= htmlspecialchars($row['amount']) ?>',
          '<?= htmlspecialchars($row['status']) ?>',
          '<?= htmlspecialchars($row['created_at']) ?>'
      )">Edit</button>
          <a href="?delete_payment=<?= $row['id'] ?>" class="btn delete-btn" onclick="return confirm('Delete this payment?')">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>

  <!-- Appointment Management -->
  <div id="section-appointment" class="form-section" style="display:none">
    <form method="POST">
        <input type="hidden" name="appointment_id" id="appointment_id">
        <input type="text" name="fullname" id="appointment_fullname" placeholder="Full Name" required>
        <input type="email" name="email" id="appointment_email" placeholder="Email" required>
        <input type="text" name="phone" id="appointment_phone" placeholder="Phone Number" required>
        <input type="text" name="doctor" id="appointment_doctor" placeholder="Doctor" required>
        <input type="text" name="date" id="appointment_date" placeholder="Date" required>
        <input type="text" name="time" id="appointment_time" placeholder="Time" required>
        <input type="text" name="note_appointment" id="appointment_note" placeholder="Note">
        <button type="submit" name="save_appointment" class="btn">Save</button>
    </form>
    <table>
      <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Doctor</th>
        <th>Date</th>
        <th>Time</th>
        <th>Note</th>
        <th>Action</th>
      </tr>
      <?php while ($row = mysqli_fetch_assoc($appointments)): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['fullname']) ?></td>
        <td><?= htmlspecialchars($row['email'])?></td>
        <td><?= htmlspecialchars($row['phone']) ?></td>
        <td><?= htmlspecialchars($row['doctor'])?></td>
        <td><?= htmlspecialchars($row['date']) ?></td>
        <td><?= htmlspecialchars($row['time']) ?></td>
        <td><?= htmlspecialchars($row['note']) ?></td>
        <td>
          <button type="button" class="btn" onclick="editAppointment(
          '<?= $row['id'] ?>',
          '<?= htmlspecialchars($row['fullname']) ?>',
          '<?= htmlspecialchars($row['email']) ?>',
          '<?= htmlspecialchars($row['phone']) ?>',
          '<?= htmlspecialchars($row['doctor']) ?>',
          '<?= htmlspecialchars($row['date']) ?>',
          '<?= htmlspecialchars($row['time']) ?>',
          '<?= htmlspecialchars($row['note']) ?>'
          )">Edit </button>
          <a href="?delete_appointment=<?= $row['id'] ?>" class="btn delete-btn" onclick="return confirm('Delete this schedule?')">Delete</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </table>
  </div>
</div>
</body>
</html>