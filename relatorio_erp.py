import mysql.connector
from datetime import datetime

def gerar_relatorio_executivo():
    try:
        conexao = mysql.connector.connect(
            host="localhost",
            user="root",
            password="",
            database="techstore"
        )
        cursor = conexao.cursor(dictionary=True)

        print("=" * 58)
        print(f"  TECHSTORE MINI-ERP — RELATÓRIO ANALÍTICO ({datetime.now().strftime('%d/%m/%Y %H:%M')})")
        print("=" * 58)

        # 1. Análise de Estoque e Reposição
        cursor.execute("SELECT id, nome, preco, estoque FROM produtos ORDER BY estoque ASC")
        produtos = cursor.fetchall()

        valor_total_estoque = sum(float(p["preco"]) * int(p["estoque"]) for p in produtos)
        criticos = [p for p in produtos if int(p["estoque"]) < 5]

        print(f"\n[ESTOQUE] Total de SKUs: {len(produtos)} | Patrimônio em Estoque: R$ {valor_total_estoque:,.2f}")
        if criticos:
            print("⚠️  ALERTA DE REPOSIÇÃO (abaixo de 5 unidades):")
            for item in criticos:
                sugestao = 10 - int(item["estoque"])
                print(f"   - #{item['id']} {item['nome']}: {item['estoque']} un. (Sugestão de compra: +{sugestao} un.)")
        else:
            print("✅ Todos os produtos estão com níveis saudáveis de estoque.")

        # 2. Análise de Pedidos e Faturamento
        cursor.execute("SELECT status, COUNT(*) AS qtd, COALESCE(SUM(valor_total), 0) AS total FROM pedidos GROUP BY status")
        resumo_pedidos = cursor.fetchall()

        faturamento = sum(float(r["total"]) for r in resumo_pedidos)
        total_ped = sum(int(r["qtd"]) for r in resumo_pedidos)

        print(f"\n[VENDAS]  Pedidos Registrados: {total_ped} | Faturamento Bruto: R$ {faturamento:,.2f}")
        for r in resumo_pedidos:
            print(f"   - {r['status']}: {r['qtd']} pedido(s) | R$ {float(r['total']):,.2f}")

        print("\n" + "=" * 58)

    except mysql.connector.Error as err:
        print(f"❌ Erro ao conectar no MySQL: {err}")
    finally:
        if 'conexao' in locals() and conexao.is_connected():
            cursor.close()
            conexao.close()

if __name__ == "__main__":
    gerar_relatorio_executivo()