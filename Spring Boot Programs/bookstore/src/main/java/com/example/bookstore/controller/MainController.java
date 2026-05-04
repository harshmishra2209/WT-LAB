package com.example.bookstore.controller;

import com.example.bookstore.entity.User;
import com.example.bookstore.repository.BookRepository;
import com.example.bookstore.repository.UserRepository;
import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.stereotype.Controller;
import org.springframework.ui.Model;
import org.springframework.web.bind.annotation.*;

@Controller
public class MainController {

    @Autowired
    UserRepository userRepo;

    @Autowired
    BookRepository bookRepo;

    // Home
    @GetMapping("/")
    public String home() {
        return "home";
    }

    // Login Page
    @GetMapping("/login")
    public String login() {
        return "login";
    }

    // Registration Page
    @GetMapping("/register")
    public String register() {
        return "register";
    }

    // Save User
    @PostMapping("/saveUser")
    public String saveUser(User user) {
        userRepo.save(user);
        return "login";
    }

    @PostMapping("/login")
    public String processLogin() {
        return "redirect:/catalog";
    }

    // Catalog Page
    @GetMapping("/catalog")
    public String catalog(Model model) {
        model.addAttribute("books", bookRepo.findAll());
        return "catalog";
    }
}
