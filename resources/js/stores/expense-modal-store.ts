import { Budget } from "@/types/budget";
import { Category } from "@/types/category";
import { Expense } from "@/types/expense";
import { create } from "zustand";
import { devtools } from "zustand/middleware";

type ExpenseModalStore = {
    open: boolean;
    budget: Budget | null;
    categories: Category[];
    expense: Expense | null;
    openCreateModal: () => void;
    openEditModal: (expense: Expense) => void;
    closeModal: () => void;
    setBudget: (budget: Budget) => void;
    setCategories: (categories: Category[]) => void;
};

export const useExpenseModalStore = create<ExpenseModalStore>()(
    devtools((set) => ({
        open: false,
        budget: null,
        categories: [],
        expense: null,
        openCreateModal: () => set({ open: true }),
        openEditModal: (expense: Expense) => set({ open: true, expense }),
        closeModal: () => set({ open: false, expense: null }),
        setBudget: (budget: Budget) => set({ budget }),
        setCategories: (categories: Category[]) => set({ categories }),
    })),
);
