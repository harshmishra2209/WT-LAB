package com.example.login_attempt_33.controller;

import com.example.login_attempt_33.entity.User;
import com.example.login_attempt_33.repository.UserRepository;
import com.example.login_attempt_33.service.UserService;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.web.bind.annotation.*;

@RestController
public class AuthController {

    @Autowired
    UserService service;

    @Autowired
    UserRepository repo;   // ✅ ADD THIS

    // REGISTER API
    @PostMapping("/register")
    public String register(@RequestBody User user) {
        repo.save(user);
        return "User Registered";
    }

    // LOGIN API
    @PostMapping("/login")
    public String login(@RequestBody User user) {
        return service.login(user.getUsername(), user.getPassword());
    }
}