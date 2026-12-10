import csv
import json
import requests

API_URL = "http://localhost:3000/produtos"


def buscar_produtos():
    resposta = requests.get(API_URL, timeout=5)
    resposta.raise_for_status()
    return resposta.json()


def processar_relatorios(produtos):
    # Calcula o valor total em estoque e identifica itens com estoque baixo (< 10)
    valor_total_estoque = sum(float(p["preco"]) * int(p["estoque"]) for p in produtos)
    estoque_critico = [p["nome"] for p in produtos if int(p["estoque"]) < 10]

    # 1. Exportar catálogo completo para CSV
    arquivo_csv = open("estoque_techstore.csv", "w", newline="", encoding="utf-8")
    try:
        escritor = csv.writer(arquivo_csv)
        escritor.writerow(["ID", "Produto", "Preco_Unitario", "Estoque", "Valor_Total_Item"])
        for p in produtos:
            total_item = float(p["preco"]) * int(p["estoque"])
            escritor.writerow([p["id"], p["nome"], p["preco"], p["estoque"], f"{total_item:.2f}"])
    finally:
        arquivo_csv.close()

    # 2. Exportar resumo gerencial para JSON
    resumo = {
        "total_produtos_cadastrados": len(produtos),
        "valor_total_estoque": round(valor_total_estoque, 2),
        "alerta_estoque_baixo": estoque_critico,
    }
    with open("resumo_executivo.json", "w", encoding="utf-8") as arquivo_json:
        json.dump(resumo, arquivo_json, indent=4, ensure_ascii=False)

    return resumo


if __name__ == "__main__":
    try:
        print("🔄 Conectando à API da TechStore...")
        lista_produtos = buscar_produtos()
        resumo_gerado = processar_relatorios(lista_produtos)

        print("✅ Relatórios gerados com sucesso!")
        print(f"📦 Total de produtos: {resumo_gerado['total_produtos_cadastrados']}")
        print(f"💰 Valor total em estoque: R$ {resumo_gerado['valor_total_estoque']:.2f}")
        print(f"⚠️ Estoque crítico (< 10 un.): {', '.join(resumo_gerado['alerta_estoque_baixo']) or 'Nenhum'}")
    except requests.exceptions.ConnectionError:
        print("❌ Erro: Não foi possível conectar à API. Verifique se o servidor Node.js está rodando na porta 3000.")
    except Exception as erro:
        print(f"❌ Erro inesperado ao gerar relatórios: {erro}")