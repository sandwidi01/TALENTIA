"use client";

import { useEffect, useState } from "react";
import { api, ApiError } from "@/lib/api";
import type { Category } from "@/lib/types";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import { toast } from "sonner";

export function AdminCategories() {
  const [categories, setCategories] = useState<Category[]>([]);
  const [name, setName] = useState("");
  const [description, setDescription] = useState("");

  async function load() {
    const { data } = await api.get<{ data: Category[] }>("/admin/categories");
    setCategories(data);
  }

  useEffect(() => {
    load().catch(() => toast.error("Chargement impossible"));
  }, []);

  async function create(e: React.FormEvent) {
    e.preventDefault();
    try {
      await api.post("/admin/categories", { name, description: description || null });
      setName("");
      setDescription("");
      toast.success("Catégorie créée.");
      load();
    } catch (err) {
      toast.error(err instanceof ApiError ? err.message : "Création impossible");
    }
  }

  async function remove(c: Category) {
    try {
      await api.delete(`/admin/categories/${c.id}`);
      setCategories((list) => list.filter((x) => x.id !== c.id));
      toast.success("Catégorie supprimée.");
    } catch {
      toast.error("Suppression impossible");
    }
  }

  return (
    <div className="space-y-6">
      <form onSubmit={create} className="flex flex-wrap items-end gap-3">
        <div className="space-y-2">
          <Label htmlFor="c-name">Nom</Label>
          <Input id="c-name" value={name} onChange={(e) => setName(e.target.value)} required />
        </div>
        <div className="flex-1 space-y-2">
          <Label htmlFor="c-desc">Description</Label>
          <Input
            id="c-desc"
            value={description}
            onChange={(e) => setDescription(e.target.value)}
          />
        </div>
        <Button type="submit">Ajouter</Button>
      </form>

      <Table>
        <TableHeader>
          <TableRow>
            <TableHead>Nom</TableHead>
            <TableHead>Modèles</TableHead>
            <TableHead className="text-right">Actions</TableHead>
          </TableRow>
        </TableHeader>
        <TableBody>
          {categories.map((c) => (
            <TableRow key={c.id}>
              <TableCell className="font-medium">{c.name}</TableCell>
              <TableCell>{c.templates_count ?? 0}</TableCell>
              <TableCell className="text-right">
                <Button size="sm" variant="destructive" onClick={() => remove(c)}>
                  Supprimer
                </Button>
              </TableCell>
            </TableRow>
          ))}
        </TableBody>
      </Table>
    </div>
  );
}
