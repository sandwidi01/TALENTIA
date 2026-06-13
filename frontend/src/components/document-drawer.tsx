"use client";

import { useEffect, useState } from "react";
import { api, ApiError } from "@/lib/api";
import type { Document } from "@/lib/types";
import {
  Drawer,
  DrawerContent,
  DrawerDescription,
  DrawerFooter,
  DrawerHeader,
  DrawerTitle,
} from "@/components/ui/drawer";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { toast } from "sonner";

interface Props {
  document: Document | null;
  open: boolean;
  onOpenChange: (open: boolean) => void;
  onSaved: (doc: Document) => void;
}

type ContentMap = Record<string, Record<string, string>>;

export function DocumentDrawer({ document, open, onOpenChange, onSaved }: Props) {
  const [title, setTitle] = useState("");
  const [content, setContent] = useState<ContentMap>({});
  const [saving, setSaving] = useState(false);

  useEffect(() => {
    if (document) {
      setTitle(document.title);
      setContent((document.content as ContentMap) ?? {});
    }
  }, [document]);

  const sections = document?.template?.content?.sections ?? [];

  function setField(sectionKey: string, field: string, value: string) {
    setContent((c) => ({
      ...c,
      [sectionKey]: { ...(c[sectionKey] ?? {}), [field]: value },
    }));
  }

  async function save() {
    if (!document) return;
    setSaving(true);
    try {
      const { data } = await api.put<{ data: Document }>(`/documents/${document.id}`, {
        title,
        content,
      });
      toast.success("Document enregistré.");
      onSaved(data);
      onOpenChange(false);
    } catch (err) {
      toast.error(err instanceof ApiError ? err.message : "Enregistrement impossible");
    } finally {
      setSaving(false);
    }
  }

  return (
    <Drawer open={open} onOpenChange={onOpenChange}>
      <DrawerContent>
        <div className="mx-auto w-full max-w-2xl overflow-y-auto">
          <DrawerHeader>
            <DrawerTitle>Modifier le document</DrawerTitle>
            <DrawerDescription>
              {document?.template?.name
                ? `Modèle : ${document.template.name}`
                : "Document libre"}
            </DrawerDescription>
          </DrawerHeader>

          <div className="space-y-6 px-4 pb-4">
            <div className="space-y-2">
              <Label htmlFor="doc-title">Titre</Label>
              <Input
                id="doc-title"
                value={title}
                onChange={(e) => setTitle(e.target.value)}
              />
            </div>

            {sections.map((section) => (
              <div key={section.key} className="space-y-3 rounded-lg border p-4">
                <h3 className="font-medium">{section.label}</h3>
                <div className="grid gap-3 sm:grid-cols-2">
                  {section.fields.map((field) => (
                    <div key={field} className="space-y-1.5">
                      <Label htmlFor={`${section.key}-${field}`} className="capitalize">
                        {field.replace(/_/g, " ")}
                      </Label>
                      <Input
                        id={`${section.key}-${field}`}
                        value={content[section.key]?.[field] ?? ""}
                        onChange={(e) => setField(section.key, field, e.target.value)}
                      />
                    </div>
                  ))}
                </div>
              </div>
            ))}
          </div>

          <DrawerFooter>
            <Button onClick={save} disabled={saving}>
              {saving ? "Enregistrement…" : "Enregistrer"}
            </Button>
            <Button variant="outline" onClick={() => onOpenChange(false)}>
              Annuler
            </Button>
          </DrawerFooter>
        </div>
      </DrawerContent>
    </Drawer>
  );
}
