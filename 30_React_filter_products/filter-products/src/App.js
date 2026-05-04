import React from "react";
import { useSelector, useDispatch } from "react-redux";

function App() {
  const { products, filter } = useSelector(state => state);
  const dispatch = useDispatch();

  // 4: Filter logic
  const filteredProducts = products.filter(p => {
    return (
      (filter.category === "All" || p.category === filter.category) &&
      p.price >= filter.price
    );
  });

  return (
    <div style={{ padding: "20px" }}>
      <h2>Product Filter</h2>

      {/* Category Filter */}
      <select
        onChange={(e) =>
          dispatch({ type: "SET_CATEGORY", payload: e.target.value })
        }
      >
        <option>All</option>
        <option>Electronics</option>
        <option>Clothing</option>
      </select>

      {/* Price Filter */}
      <input
        type="number"
        placeholder="Min Price"
        onChange={(e) =>
          dispatch({ type: "SET_PRICE", payload: Number(e.target.value) })
        }
      />

      {/* Reset */}
      <button onClick={() => dispatch({ type: "RESET" })}>
        Reset
      </button>

      <hr />

      {/* Display Products */}
      {filteredProducts.map(p => (
        <div key={p.id}>
          {p.name} - {p.category} - ₹{p.price}
        </div>
      ))}
    </div>
  );
}

export default App;