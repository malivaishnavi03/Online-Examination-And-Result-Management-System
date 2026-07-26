<!DOCTYPE html>
<html>
<head>
    <title>Register</title>

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #1f2a38, #2c3e50);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* Box */
.box {
    background: #2f3e55;
    padding: 30px;
    border-radius: 15px;
    width: 350px;
    text-align: center;
    color: white;
}

/* Inputs */
input, select {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 8px;
    border: none;
    background: #3e5676;
    color: white;
}

/* Button */
button {
    width: 100%;
    padding: 12px;
    background: linear-gradient(45deg, #00c6ff, #0072ff);
    border: none;
    border-radius: 8px;
    color: white;
    font-weight: bold;
    cursor: pointer;
}

button:hover {
    transform: scale(1.05);
}

/* Hide sections */
.hidden {
    display: none;
}
</style>
</head>

<body>

<div class="box">

<h2>Register</h2>

<form action="../backend/register.php" method="POST">

    <!-- Role -->
    <select name="role" id="role" onchange="showForm()" required>
        <option value="">Select Role</option>
        <option value="student">Student</option>
        <option value="teacher">Teacher</option>
    </select>

    <!-- Common Fields -->
    <input type="text" name="name" placeholder="Enter Name" required>
    <input type="email" name="email" placeholder="Enter Email" required>
    <input type="password" name="password"
       placeholder="Enter Password"
       pattern="^(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{6,}$"
       title="Password must contain at least 1 uppercase letter, 1 number, 1 special character and be at least 6 characters long"
       required>
    <!-- ================= STUDENT FORM ================= -->
    <div id="studentForm" class="hidden">

        <input type="text" name="prn" onkeypress="return onlyNumber(event)" placeholder="Enter PRN">  
              <input type="text" name="course" placeholder="Enter Course">
        <input type="text" inputmode="numeric" name="roll_no"
    onkeypress="return onlyNumber(event)"
    placeholder="Enter Roll No">

        <select name="year" required>
            <option value="">Select Year</option>
            <option value="1">1st Year</option>
            <option value="2">2nd Year</option>
            <option value="3">3rd Year</option>
            <option value="4">4th Year</option>
        </select>

    </div>

    <!-- ================= TEACHER FORM ================= -->
    <div id="teacherForm" class="hidden">

<input type="text" name="contact" 
       placeholder="Enter Contact No"
       maxlength="10"
       pattern="[0-9]{10}"
       inputmode="numeric"
       onkeypress="return onlyNumber(event)"
       required>
    </div>

    <button type="submit">Register</button>

</form>

<p>Already have account? <a href="login.php" style="color:#00c6ff;">Login here</a></p>

</div>

<!--Auto remove letters if pasted-->
<script>
document.querySelectorAll('input[name="contact"], input[name="prn"], input[name="roll_no"]').forEach(input => {
    input.addEventListener('input', function () {
        this.value = this.value.replace(/[^0-9]/g, '');
    });
});
</script>
<script>
function onlyNumber(evt) {
    let charCode = evt.which ? evt.which : evt.keyCode;

    // Allow only numbers (0-9)
    if (charCode < 48 || charCode > 57) {
        return false;
    }
    return true;
}
</script>

<script>
function showForm() {

    let role = document.getElementById("role").value;

    let student = document.getElementById("studentForm");
    let teacher = document.getElementById("teacherForm");

    // Student fields
    let prn = document.querySelector('input[name="prn"]');
    let course = document.querySelector('input[name="course"]');
    let roll = document.querySelector('input[name="roll_no"]');
    let year = document.querySelector('select[name="year"]');

    // Teacher field
    let contact = document.querySelector('input[name="contact"]');

    if(role === "student") {

        student.classList.remove("hidden");
        teacher.classList.add("hidden");

        // Student required
        prn.setAttribute("required", "true");
        course.setAttribute("required", "true");
        roll.setAttribute("required", "true");
        year.setAttribute("required", "true");

        // Teacher not required
        contact.removeAttribute("required");

    }
    else if(role === "teacher") {

        teacher.classList.remove("hidden");
        student.classList.add("hidden");

        // Teacher required
        contact.setAttribute("required", "true");

        // Student not required
        prn.removeAttribute("required");
        course.removeAttribute("required");
        roll.removeAttribute("required");
        year.removeAttribute("required");

    }
    else {

        student.classList.add("hidden");
        teacher.classList.add("hidden");

        // Remove all required
        prn.removeAttribute("required");
        course.removeAttribute("required");
        roll.removeAttribute("required");
        year.removeAttribute("required");
        contact.removeAttribute("required");
    }
}
</script>

</body>
</html>