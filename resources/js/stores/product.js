import { defineStore } from "pinia";

export const useProductStore = defineStore("product", {
  state: () => ({
    solutions: [],
  }),
  actions: {
    addSolutions(solutions) {
      this.solutions = solutions;
    },
  },
});
