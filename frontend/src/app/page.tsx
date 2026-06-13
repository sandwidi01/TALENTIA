import Link from "next/link";
import { Button } from "@/components/ui/button";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";

const features = [
  {
    title: "Modèles professionnels",
    desc: "CV, lettres de motivation et bannières conçus pour faire bonne impression.",
  },
  {
    title: "Édition simple",
    desc: "Remplissez des champs guidés, sans aucune compétence technique requise.",
  },
  {
    title: "100 % gratuit",
    desc: "Tous les modèles, toutes les fonctionnalités. Sans filigrane, sans carte bancaire.",
  },
];

export default function Home() {
  return (
    <div className="mx-auto max-w-6xl px-4">
      {/* Hero */}
      <section className="flex flex-col items-center gap-6 py-24 text-center">
        <Badge variant="secondary" className="rounded-full px-3 py-1">
          Gratuit, sans filigrane
        </Badge>
        <h1 className="max-w-3xl text-4xl font-bold tracking-tight sm:text-6xl">
          Créez des documents professionnels en quelques minutes
        </h1>
        <p className="max-w-2xl text-lg text-muted-foreground">
          Talentia vous aide à concevoir vos CV, lettres de motivation et bannières
          à partir de modèles soignés — simplement, et gratuitement.
        </p>
        <div className="flex flex-wrap items-center justify-center gap-3">
          <Button size="lg" asChild>
            <Link href="/register">Commencer gratuitement</Link>
          </Button>
          <Button size="lg" variant="outline" asChild>
            <Link href="/templates">Parcourir les modèles</Link>
          </Button>
        </div>
      </section>

      {/* Features */}
      <section className="grid gap-6 pb-24 md:grid-cols-3">
        {features.map((f) => (
          <Card key={f.title}>
            <CardHeader>
              <CardTitle>{f.title}</CardTitle>
            </CardHeader>
            <CardContent className="text-muted-foreground">{f.desc}</CardContent>
          </Card>
        ))}
      </section>
    </div>
  );
}
