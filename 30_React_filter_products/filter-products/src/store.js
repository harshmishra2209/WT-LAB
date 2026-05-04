import { createStore } from "redux";

const initialState = {
  products: [
    { id: 1, name: "Laptop", category: "Electronics", price: 50000 },
    { id: 2, name: "Shirt", category: "Clothing", price: 1500 },
    { id: 3, name: "Phone", category: "Electronics", price: 20000 },
    { id: 4, name: "Shoes", category: "Clothing", price: 3000 }
  ],
  filter: {
    category: "All",
    price: 0
  }
};

// Reducer (3)
function reducer(state = initialState, action) {
  switch (action.type) {
    case "SET_CATEGORY":
      return {
        ...state,
        filter: { ...state.filter, category: action.payload }
      };

    case "SET_PRICE":
      return {
        ...state,
        filter: { ...state.filter, price: action.payload }
      };

    case "RESET":
      return {
        ...state,
        filter: { category: "All", price: 0 }
      };

    default:
      return state;
  }
}

export const store = createStore(reducer);