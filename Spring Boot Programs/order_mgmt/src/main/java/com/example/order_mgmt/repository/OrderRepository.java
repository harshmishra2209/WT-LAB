package com.example.order_mgmt.repository;

import com.example.order_mgmt.entity.Order;
import org.springframework.data.jpa.repository.JpaRepository;

public interface OrderRepository extends JpaRepository<Order, Long>
{

}