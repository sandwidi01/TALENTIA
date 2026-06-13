"use client";

import { useEffect, useState } from "react";
import { useRouter } from "next/navigation";
import { api, ApiError } from "@/lib/api";
import { useAuth } from "@/contexts/auth-context";
import type { Template } from "@/lib/types";
import { Button } from "@/components/ui/button";
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Skeleton } from "@/components/ui/skeleton";
import { toast } from "sonner";

const TYPE_LABELS: Record<string, string> = {
  cv: "CV",
  lettre: "Lettre",
  banniere: "Bannière",
};

export default function TemplatesPage() {
  const { user } = useAuth();
  const router = useRouter();
  const [templates, setTemplates] = useState<Template[] | null>(null);

  useEffect(() => {
    api
      .get<{ data: Template[] }>("/templates")
      .then((res) => setTemplates(res.data))
      .catch(() => setTemplates([]));
  }, []);

  async function useTemplate(template: Template) {
    if (!user) {
      toast.info("Connectez-vous pour utiliser ce modèle.");
      router.push("/login");
      return;
    }
    try {
      const { data } = await api.post<{ data: { id: number } }>("/documents", {
        title: `${template.name} — ${new Date().toLocaleDateString("fr-FR")}`,
        template_id: template.id,
        content: {},
      });
      toast.success("Document créé.");
      router.push(`/dashboard?doc=${data.id}`);
    } catch (err) {
      toast.error(err instanceof ApiError ? err.message : "Création impossible");
    }
  }

  return (
    <div className="mx-auto max-w-6xl px-4 py-12">
      <div className="mb-8">
        <h1 className="text-3xl font-bold tracking-tight">Modèles</h1>
        <p className="text-muted-foreground">
          Choisissez un modèle pour démarrer votre document.
        </p>
      </div>

      {templates === null ? (
        <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          {Array.from({ length: 6 }).map((_, i) => (
            <Skeleton key={i} className="h-40 w-full rounded-xl" />
          ))}
        </div>
      ) : templates.length === 0 ? (
        <p className="text-muted-foreground">Aucun modèle disponible pour le moment.</p>
      ) : (
        <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          {templates.map((t) => (
            <Card key={t.id} className="flex flex-col">
              <CardHeader>
                <div className="flex items-center justify-between">
                  <CardTitle className="text-lg">{t.name}</CardTitle>
                  <Badge variant="secondary">{TYPE_LABELS[t.type] ?? t.type}</Badge>
                </div>
                <CardDescription>{t.description}</CardDescription>
              </CardHeader>
              <CardContent className="mt-auto">
                <Button className="w-full" onClick={() => useTemplate(t)}>
                  Utiliser ce modèle
                </Button>
              </CardContent>
            </Card>
          ))}
        </div>
      )}
    </div>
  );
}
