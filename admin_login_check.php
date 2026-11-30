<?php   
				session_start();
				$conn = mysqli_connect("localhost","root","");
				if (mysqli_connect_errno())
				{
					echo "Failed to connect to MySQL: " . mysqli_connect_error();
				}
				mysqli_select_db($conn,"dbms_p1");
				if(isset($_POST['submit'])){
					$username=$_POST["username"];
					$password=$_POST["password"];
					$stmt = $conn->prepare("select name from admin where username=? and password=?");
					$stmt->bind_param("ss", $username, $password);
					$stmt->execute();
					
					
					$result = $stmt->get_result();
					
					$row2=mysqli_fetch_row($result);
					if (mysqli_num_rows($result) > 0) {
						
						$_SESSION['username'] = $username;
						
							echo ("<SCRIPT LANGUAGE='JavaScript'>
							window.alert('Welcome RTO Admin')
							window.location.href='rto_admin.php'
							</SCRIPT>");
					}
					else {
							echo ("<SCRIPT LANGUAGE='JavaScript'>
							window.alert('Invalid Credentials')
							window.location.href='admin_login.php'
							</SCRIPT>");
					}
				}
?>