const registerForm = document.querySelector(".registerForm");

registerForm.addEventListener("submit", async (e) => {
  e.preventDefault();
  const username = registerForm.querySelector("input[name='username']").value;

  const password = registerForm.querySelector("input[name='password']").value;

  const cofrmPass = registerForm.querySelector("input[name='Cnfrmpassword']").value;

  console.log(password);
  console.log(cofrmPass);
  if (password.length < 8) {
    alert("Error: password should be 8 characters long");
  } else if(password !== cofrmPass) {
    alert("Error: Passwords do not match");
  } else {
    const formData = new FormData();
    formData.append("username", username);
    formData.append("password", password);

    const res = await fetch("../api/auth/register.php", {
      method: "POST",
      body: formData,
    });

    e.preventDefault();
    const data = await res.json();

    if (data.success) {
      alert("Register Complete");
      window.location.href = "index.php";
    } else {
      alert("Error:", data.error);
    }
  }
});
