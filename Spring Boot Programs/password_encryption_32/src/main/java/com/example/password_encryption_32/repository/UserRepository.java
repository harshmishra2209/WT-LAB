package com.example.password_encryption_32.repository;


import com.example.password_encryption_32.entity.User;
import org.springframework.data.jpa.repository.JpaRepository;

public interface UserRepository extends JpaRepository<User, Long> {
    User findByUsername(String username);
}