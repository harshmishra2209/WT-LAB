package com.example.password_encryption_32.controller;


import com.example.password_encryption_32.entity.User;
import com.example.password_encryption_32.repository.UserRepository;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.security.crypto.password.PasswordEncoder;
import org.springframework.web.bind.annotation.*;

@RestController
public class AuthController {

    @Autowired
    UserRepository repo;

    @Autowired
    PasswordEncoder encoder;

    // 2. Register (store encrypted password)
    @PostMapping("/register")
    public String register(@RequestBody User user) {
        user.setPassword(encoder.encode(user.getPassword())); // encrypt
        repo.save(user);
        return "User Registered";
    }

    // 3 & 4. Login (validate password)
    @PostMapping("/login")
    public String login(@RequestBody User user) {

        User dbUser = repo.findByUsername(user.getUsername());

        if (dbUser == null) {
            return "User not found";
        }

        // compare encrypted password
        if (encoder.matches(user.getPassword(), dbUser.getPassword())) {
            return "Login Successful";
        } else {
            return "Invalid Password";
        }
    }
}