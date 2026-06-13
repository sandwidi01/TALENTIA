"use client";

import { useCallback, useEffect, useState } from "react";
import { useRouter } from "next/navigation";
import Link from "next/link";
import { api, ApiError } from "@/lib/api";
import { useAuth } from "@/contexts/auth-context";
import type { Document } from "@/lib/types";
import { Button } from "@/components/ui/button";
import { Card, CardContent, CardFooter, CardHeader, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Skeleton } from "@/components/ui/skeleton";
import { DocumentDrawer } from "@/components/document-drawer";
import { toast } from "sonner";

export default function DashboardPage() {
  const { user, loading } = useAuth();
  const router = useRouter();
  const [documents, setDocuments] = useState<Document[] | null>(null);
  const [editing, setEditing] = useState<Document | null>(null);
  const [drawerOpen, setDrawerOpen] = useState(false);

  useEffect(() => {
    if (!loading && !user) router.replace("/login");
  }, [loading, user, router]);

  const load = useCallback(async () => {
    try {
      const { data } = await api.get<{ data: Document[] }>("/documents");
      setDocuments(data);
    } catch {
      setDocuments([]);
    }
  }, []);

  useEffect(() => {
    if (user) load();
  }, [user, load]);

  function openEditor(doc: Document) {
    setEditing(doc);
    setDrawerOpen(true);
  }

  function onSaved(updated: Document) {
    setDocuments((docs) => docs?.map((d) => (d.id === updated.id ? updated : d)) ?? null);
  }

  async function remove(doc: Document) {
    try {
      await api.delete(`/documents/${doc.id}`);
      setDocuments((docs) => docs?.filter((d) => d.id !== doc.id) ?? null);
      toast.success("Document supprimé.");
    } catch (err) {
      toast.error(err instanceof ApiError ? err.message : "Suppression impossible");
    }
  }

  if (loading || !user) {
    return (
      <div className="mx-auto max-w-6xl px-4 py-12">
        <Skeleton className="h-40 w-full rounded-xl" />
      </div>
    );
  }

  return (
    <div className="mx-auto max-w-6xl px-4 py-12">
      <div className="mb-8 flex items-center justify-between">
        <div>
          <h1 className="text-3xl font-bold tracking-tight">Mes documents</h1>
          <p className="text-muted-foreground">Créez, modifiez et gérez vos documents.</p>
        </div>
        <Button asChild>
          <Link href="/templates">Nouveau document</Link>
        </Button>
      </div>

      {documents === null ? (
        <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          {Array.from({ length: 3 }).map((_, i) => (
            <Skeleton key={i} className="h-44 w-full rounded-xl" />
          ))}
        </div>
      ) : documents.length === 0 ? (
        <Card className="py-12 text-center">
          <CardContent className="space-y-4">
            <p className="text-muted-foreground">Vous n&apos;avez pas encore de document.</p>
            <Button asChild>
              <Link href="/templates">Choisir un modèle</Link>
            </Button>
          </CardContent>
        </Card>
      ) : (
        <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          {documents.map((doc) => (
            <Card key={doc.id} className="flex flex-col">
              <CardHeader>
                <div className="flex items-start justify-between gap-2">
                  <CardTitle className="text-lg">{doc.title}</CardTitle>
                  {doc.template && <Badge variant="secondary">{doc.template.type}</Badge>}
                </div>
              </CardHeader>
              <CardContent className="text-sm text-muted-foreground">
                {doc.template?.name ?? "Document libre"}
              </CardContent>
              <CardFooter className="mt-auto gap-2">
                <Button className="flex-1" onClick={() => openEditor(doc)}>
                  Modifier
                </Button>
                <Button variant="outline" onClick={() => remove(doc)}>
                  Supprimer
                </Button>
              </CardFooter>
            </Card>
          ))}
        </div>
      )}

      <DocumentDrawer
        document={editing}
        open={drawerOpen}
        onOpenChange={setDrawerOpen}
        onSaved={onSaved}
      />
    </div>
  );
}
