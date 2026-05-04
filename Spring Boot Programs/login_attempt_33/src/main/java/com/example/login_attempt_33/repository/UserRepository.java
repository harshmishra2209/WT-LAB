package com.example.login_attempt_33.repository;

import com.example.login_attempt_33.entity.User;
import org.springframework.data.jpa.repository.JpaRepository;

public interface UserRepository extends JpaRepository<User, Long> {
    User findByUsername(String username);
}