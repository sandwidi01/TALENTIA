"use client";

import { useEffect, useState } from "react";
import { api, ApiError } from "@/lib/api";
import type { Category, Template, TemplateType } from "@/lib/types";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";
import { Badge } from "@/components/ui/badge";
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from "@/components/ui/dialog";
import { toast } from "sonner";

const TYPES: TemplateType[] = ["cv", "lettre", "banniere"];

export function AdminTemplates() {
  const [templates, setTemplates] = useState<Template[]>([]);
  const [categories, setCategories] = useState<Category[]>([]);
  const [open, setOpen] = useState(false);
  const [form, setForm] = useState({
    name: "",
    type: "cv" as TemplateType,
    description: "",
    category_id: "",
    is_published: true,
  });

  async function load() {
    const [t, c] = await Promise.all([
      api.get<{ data: Template[] }>("/admin/templates"),
      api.get<{ data: Category[] }>("/admin/categories"),
    ]);
    setTemplates(t.data);
    setCategories(c.data);
  }

  useEffect(() => {
    load().catch(() => toast.error("Chargement impossible"));
  }, []);

  async function create() {
    try {
      await api.post("/admin/templates", {
        name: form.name,
        type: form.type,
        description: form.description || null,
        category_id: form.category_id ? Number(form.category_id) : null,
        is_published: form.is_published,
      });
      toast.success("Modèle créé.");
      setOpen(false);
      setForm({ name: "", type: "cv", description: "", category_id: "", is_published: true });
      load();
    } catch (err) {
      toast.error(err instanceof ApiError ? err.message : "Création impossible");
    }
  }

  async function togglePublish(t: Template) {
    try {
      await api.put(`/admin/templates/${t.id}`, {
        name: t.name,
        type: t.type,
        is_published: !t.is_published,
      });
      load();
    } catch {
      toast.error("Mise à jour impossible");
    }
  }

  async function remove(t: Template) {
    try {
      await api.delete(`/admin/templates/${t.id}`);
      setTemplates((list) => list.filter((x) => x.id !== t.id));
      toast.success("Modèle supprimé.");
    } catch {
      toast.error("Suppression impossible");
    }
  }

  return (
    <div className="space-y-4">
      <div className="flex justify-end">
        <Dialog open={open} onOpenChange={setOpen}>
          <DialogTrigger render={<Button>Nouveau modèle</Button>} />
          <DialogContent>
            <DialogHeader>
              <DialogTitle>Nouveau modèle</DialogTitle>
              <DialogDescription>Ajoutez un modèle au catalogue.</DialogDescription>
            </DialogHeader>
            <div className="space-y-4">
              <div className="space-y-2">
                <Label htmlFor="t-name">Nom</Label>
                <Input
                  id="t-name"
                  value={form.name}
                  onChange={(e) => setForm({ ...form, name: e.target.value })}
                />
              </div>
              <div className="space-y-2">
                <Label htmlFor="t-type">Type</Label>
                <select
                  id="t-type"
                  className="h-9 w-full rounded-md border bg-transparent px-3 text-sm"
                  value={form.type}
                  onChange={(e) => setForm({ ...form, type: e.target.value as TemplateType })}
                >
                  {TYPES.map((t) => (
                    <option key={t} value={t}>
                      {t}
                    </option>
                  ))}
                </select>
              </div>
              <div className="space-y-2">
                <Label htmlFor="t-cat">Catégorie</Label>
                <select
                  id="t-cat"
                  className="h-9 w-full rounded-md border bg-transparent px-3 text-sm"
                  value={form.category_id}
                  onChange={(e) => setForm({ ...form, category_id: e.target.value })}
                >
                  <option value="">— Aucune —</option>
                  {categories.map((c) => (
                    <option key={c.id} value={c.id}>
                      {c.name}
                    </option>
                  ))}
                </select>
              </div>
              <div className="space-y-2">
                <Label htmlFor="t-desc">Description</Label>
                <Textarea
                  id="t-desc"
                  value={form.description}
                  onChange={(e) => setForm({ ...form, description: e.target.value })}
                />
              </div>
              <label className="flex items-center gap-2 text-sm">
                <input
                  type="checkbox"
                  checked={form.is_published}
                  onChange={(e) => setForm({ ...form, is_published: e.target.checked })}
                />
                Publier immédiatement
              </label>
            </div>
            <DialogFooter>
              <Button onClick={create}>Créer</Button>
            </DialogFooter>
          </DialogContent>
        </Dialog>
      </div>

      <Table>
        <TableHeader>
          <TableRow>
            <TableHead>Nom</TableHead>
            <TableHead>Type</TableHead>
            <TableHead>Catégorie</TableHead>
            <TableHead>Statut</TableHead>
            <TableHead className="text-right">Actions</TableHead>
          </TableRow>
        </TableHeader>
        <TableBody>
          {templates.map((t) => (
            <TableRow key={t.id}>
              <TableCell className="font-medium">{t.name}</TableCell>
              <TableCell>{t.type}</TableCell>
              <TableCell>{t.category?.name ?? "—"}</TableCell>
              <TableCell>
                <Badge variant={t.is_published ? "default" : "secondary"}>
                  {t.is_published ? "Publié" : "Brouillon"}
                </Badge>
              </TableCell>
              <TableCell className="space-x-2 text-right">
                <Button size="sm" variant="outline" onClick={() => togglePublish(t)}>
                  {t.is_published ? "Dépublier" : "Publier"}
                </Button>
                <Button size="sm" variant="destructive" onClick={() => remove(t)}>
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
