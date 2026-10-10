<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Customer Sign Up — Cravingo Bite Rush</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        body {
            background-color: #f8fafc;
            color: #1c1c1c;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .zomato-header {
            background: #fff;
            border-bottom: 1px solid #e8e8e8;
            padding: 0 40px;
            height: 72px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .zomato-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .logo-badge {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #e23744, #ff5252);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: #fff;
        }

        .logo-text .brand-name {
            font-size: 20px;
            font-weight: 900;
            color: #e23744;
            letter-spacing: -0.5px;
            display: block;
            line-height: 1;
        }

        .logo-text .brand-tag {
            font-size: 10px;
            font-weight: 700;
            color: #696969;
            letter-spacing: 2px;
            text-transform: uppercase;
            display: block;
            margin-top: 3px;
        }

        .header-link {
            color: #333;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .auth-wrapper {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 20px;
        }

        .auth-card {
            background: #fff;
            border: 1px solid #e8e8e8;
            border-radius: 20px;
            padding: 45px 40px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .auth-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .auth-header h2 {
            font-size: 26px;
            font-weight: 900;
            color: #1c1c1c;
            margin-bottom: 6px;
        }

        .auth-header p {
            font-size: 14px;
            color: #696969;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
            color: #333;
        }

        .form-input {
            width: 100%;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 13px 16px;
            font-size: 14px;
            color: #1c1c1c;
            outline: none;
            transition: 0.2s;
        }

        .form-input:focus {
            border-color: #e23744;
            background: #fff;
            box-shadow: 0 0 10px rgba(226, 55, 68, 0.15);
        }

        .btn-auth-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #e23744, #ff5252);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            transition: 0.2s;
            box-shadow: 0 4px 16px rgba(226, 55, 68, 0.35);
            margin-top: 10px;
        }

        .btn-auth-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(226, 55, 68, 0.5);
        }

        .btn-auth-submit:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .auth-footer {
            text-align: center;
            margin-top: 24px;
            font-size: 14px;
            color: #696969;
        }

        .auth-footer a {
            color: #e23744;
            text-decoration: none;
            font-weight: 800;
        }

        .footer-modern {
            text-align: center;
            padding: 20px;
            color: #696969;
            font-size: 14px;
        }

        .message {
            display: none;
            margin-bottom: 18px;
            padding: 12px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .message.success {
            display: block;
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #a7f3d0;
        }

        .message.error {
            display: block;
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }

        @media (max-width: 600px) {
            .zomato-header {
                padding: 0 20px;
            }

            .auth-card {
                padding: 35px 25px;
            }

            .header-link {
                font-size: 12px;
            }
        }
    </style>
</head>

<body>

    <nav class="zomato-header">
        <a href="cravingo-index.php" class="zomato-logo">
            <div class="logo-badge">🍽️</div>

            <div class="logo-text">
                <span class="brand-name">CRAVINGO</span>
                <span class="brand-tag">Sign Up</span>
            </div>
        </a>

        <a href="cravingo-index.php" class="header-link">
            ← Back to Home
        </a>
    </nav>

    <div class="auth-wrapper">
        <div class="auth-card">

            <div class="auth-header">
                <h2>Create Account</h2>
                <p>Join Cravingo for delicious perks & faster checkout</p>
            </div>

            <div id="messageBox" class="message" role="status"
                 aria-live="polite"></div>

            <form id="signupForm">

                <div class="form-group">
                    <label for="signupName">Full Name</label>
                    <input
                        type="text"
                        id="signupName"
                        class="form-input"
                        placeholder="e.g. Rahul Sharma"
                        autocomplete="name"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="signupEmail">Email Address</label>
                    <input
                        type="email"
                        id="signupEmail"
                        class="form-input"
                        placeholder="e.g. rahul@gmail.com"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="signupPhone">Phone Number</label>
                    <input
                        type="tel"
                        id="signupPhone"
                        class="form-input"
                        placeholder="e.g. +91 98765 43210"
                        autocomplete="tel"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="signupPassword">Create Password</label>
                    <input
                        type="password"
                        id="signupPassword"
                        class="form-input"
                        placeholder="Minimum 6 characters"
                        minlength="6"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <button
                    type="submit"
                    id="signupButton"
                    class="btn-auth-submit"
                >
                    Create Free Account →
                </button>

            </form>

            <div class="auth-footer">
                Already have an account?
                <a href="cravingo-login.php">Login here</a>
            </div>

        </div>
    </div>

    <footer class="footer-modern">
        <div class="footer-bottom">
            © 2026 Cravingo Bite Rush Ltd. 🍽️ Quick & Free Registration.
        </div>
    </footer>

    <script type="module">
        import {
            initializeApp
        } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-app.js";

        import {
            getAuth,
            onAuthStateChanged,
            createUserWithEmailAndPassword,
            updateProfile,
            signOut
        } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-auth.js";

        import {
            getFirestore,
            doc,
            setDoc,
            serverTimestamp
        } from "https://www.gstatic.com/firebasejs/10.8.0/firebase-firestore.js";

        // Firebase configuration
        const firebaseConfig = {
            apiKey: "AIzaSyAbUbJpFJ6rnyLqqnsmNcXFxk7AC0B1YRg",
            authDomain: "food-delivery-tracking-bbcd3.firebaseapp.com",
            projectId: "food-delivery-tracking-bbcd3",
            storageBucket: "food-delivery-tracking-bbcd3.firebasestorage.app",
            messagingSenderId: "650295728412",
            appId: "1:650295728412:web:62f087fb44e202f0c502d9",
            measurementId: "G-4WQHWE7XE1"
        };

        const app = initializeApp(firebaseConfig);
        const auth = getAuth(app);
        const db = getFirestore(app);

        const signupForm = document.getElementById("signupForm");
        const signupButton = document.getElementById("signupButton");
        const messageBox = document.getElementById("messageBox");

        let submitting = false;
        let redirecting = false;

        function showMessage(message, type) {
            messageBox.textContent = message;
            messageBox.className = "message " + type;
        }

        // Only redirect when Firebase confirms a signed-in user
        // AND the local app session matches that user's UID.
        onAuthStateChanged(auth, (user) => {
            if (submitting || redirecting) return;

            let localSession = null;

            try {
                localSession = JSON.parse(
                    localStorage.getItem("zomatoLoggedIn") || "null"
                );
            } catch (error) {
                localSession = null;
            }

            if (
                user &&
                localSession &&
                localSession.uid === user.uid
            ) {
                redirecting = true;
                window.location.replace("cravingo-account.php");
            }
        });

        signupForm.addEventListener("submit", async (e) => {
            e.preventDefault();

            if (submitting) return;

            const name = document.getElementById("signupName")
                .value.trim();

            const email = document.getElementById("signupEmail")
                .value.trim();

            const phone = document.getElementById("signupPhone")
                .value.trim();

            const password = document.getElementById("signupPassword")
                .value;

            if (!name || !email || !phone || !password) {
                showMessage("Please fill out all required fields!", "error");
                return;
            }

            if (password.length < 6) {
                showMessage(
                    "Password should be at least 6 characters long.",
                    "error"
                );
                return;
            }

            submitting = true;
            signupButton.disabled = true;
            signupButton.textContent = "Creating Account...";

            let createdUser = null;

            try {
                // STEP 1: Create Firebase Authentication account
                const userCredential =
                    await createUserWithEmailAndPassword(
                        auth,
                        email,
                        password
                    );

                createdUser = userCredential.user;

                // Set Firebase display name
                await updateProfile(createdUser, {
                    displayName: name
                });

                // STEP 2: Save customer details in Firestore
                await setDoc(
                    doc(db, "users", createdUser.uid),
                    {
                        uid: createdUser.uid,
                        name: name,
                        email: email,
                        phone: phone,
                        is_active: true,
                        createdAt: serverTimestamp()
                    }
                );

                // STEP 3: Register in PHP/MySQL API.
                // This endpoint must validate input and hash passwords.
                // Firebase signup remains successful even if PHP is offline.
                let mysqlSyncMessage = "";

                try {
                    const response = await fetch("../php/register.php", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({
                            uid: createdUser.uid,
                            name: name,
                            email: email,
                            phone: phone,
                            password: password
                        })
                    });

                    if (!response.ok) {
                        mysqlSyncMessage =
                            " MySQL sync needs checking.";
                    }
                } catch (syncError) {
                    console.error("PHP/MySQL sync error:", syncError);
                    mysqlSyncMessage =
                        " MySQL server could not be reached.";
                }

                // STEP 4: Store local app session only after
                // Firebase account creation and Firestore save succeed.
                localStorage.setItem(
                    "zomatoLoggedIn",
                    JSON.stringify({
                        uid: createdUser.uid,
                        name: name,
                        email: email,
                        phone: phone
                    })
                );

                showMessage(
                    "Account created successfully!" + mysqlSyncMessage,
                    "success"
                );

                // STEP 5: Redirect after successful registration
                setTimeout(() => {
                    window.location.replace("cravingo-account.php");
                }, 1000);

            } catch (error) {
                console.error("Signup error:", error);

                // Do not leave a false local login session
                localStorage.removeItem("zomatoLoggedIn");

                if (error.code === "auth/email-already-in-use") {
                    showMessage(
                        "This email already has an account. Please log in.",
                        "error"
                    );
                } else if (error.code === "auth/weak-password") {
                    showMessage(
                        "Password should be at least 6 characters long.",
                        "error"
                    );
                } else if (error.code === "auth/invalid-email") {
                    showMessage("Please enter a valid email address.", "error");
                } else if (
                    error.code === "permission-denied" ||
                    error.code === "firestore/permission-denied"
                ) {
                    showMessage(
                        "Account authentication succeeded, but saving profile data failed. Check Firestore rules before trying again.",
                        "error"
                    );
                } else {
                    showMessage(
                        "Signup failed: " + (error.message || "Please try again."),
                        "error"
                    );
                }

                // If Firebase created an account but saving its profile failed,
                // don't silently redirect. The user may still be authenticated.
                // Sign out to avoid a misleading half-completed local session.
                if (createdUser) {
                    try {
                        await signOut(auth);
                    } catch (signOutError) {
                        console.error("Sign-out error:", signOutError);
                    }
                }

                signupButton.disabled = false;
                signupButton.textContent = "Create Free Account →";
                submitting = false;
            }
        });
    </script>

</body>
</html>