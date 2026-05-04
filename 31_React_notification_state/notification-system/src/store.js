import { createStore } from "redux";

// Initial State
const initialState = {
  notifications: []
};

// Reducer (3)
function reducer(state = initialState, action) {
  switch (action.type) {
    case "ADD_NOTIFICATION":
      return {
        ...state,
        notifications: [
          ...state.notifications,
          { id: Date.now(), message: action.payload }
        ]
      };

    case "REMOVE_NOTIFICATION":
      return {
        ...state,
        notifications: state.notifications.filter(
          n => n.id !== action.payload
        )
      };

    default:
      return state;
  }
}

export const store = createStore(reducer);