package com.example.login_attempt_33.service;

import com.example.login_attempt_33.entity.User;
import com.example.login_attempt_33.repository.UserRepository;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Service;

import java.time.LocalDateTime;

@Service
public class UserService {

    private static final int MAX_ATTEMPTS = 3;
    private static final long LOCK_TIME_DURATION = 1; // minutes

    @Autowired
    UserRepository repo;

    public String login(String username, String password) {

        User user = repo.findByUsername(username);

        if (user == null) return "User not found";

        // Check if locked
        if (user.isAccountLocked()) {

            // check unlock time
            if (unlockIfTimeExpired(user)) {
                return "Account unlocked. Try again.";
            }

            return "Account is locked. Try later.";
        }

        // Validate password (simple check for exam)
        if (!user.getPassword().equals(password)) {

            user.setFailedAttempts(user.getFailedAttempts() + 1);

            if (user.getFailedAttempts() >= MAX_ATTEMPTS) {
                user.setAccountLocked(true);
                user.setLockTime(LocalDateTime.now());
            }

            repo.save(user);
            return "Invalid password";
        }

        // SUCCESS LOGIN
        user.setFailedAttempts(0);
        repo.save(user);

        return "Login successful";
    }

    // Unlock logic
    private boolean unlockIfTimeExpired(User user) {

        LocalDateTime unlockTime =
                user.getLockTime().plusMinutes(LOCK_TIME_DURATION);

        if (LocalDateTime.now().isAfter(unlockTime)) {
            user.setAccountLocked(false);
            user.setFailedAttempts(0);
            user.setLockTime(null);
            repo.save(user);
            return true;
        }

        return false;
    }
}